<?php

namespace App\Services\Peer;

use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\MentorSubjectStatus;
use App\Enums\Peer\ParticipationStatus;
use App\Models\CurriculumSubject;
use App\Models\Peer\Block;
use App\Models\Peer\PeerProfile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class MentorMatchingService
{
    public function __construct(protected MentorAvailabilityService $availability) {}

    public function search(PeerProfile $viewer, array $filters = []): LengthAwarePaginator
    {
        $subjectFilter = ! empty($filters['subject_id'])
            ? $this->resolveSubject($viewer, $filters['subject_id'])
            : null;
        $focusSubject = $subjectFilter ?? $this->resolveSubject($viewer, null);
        $search = trim((string) ($filters['search'] ?? ''));

        $query = PeerProfile::query()
            ->with([
                'user',
                'school',
                'region',
                'programme',
                'mentorSubjects' => fn ($query) => $query->where('status', MentorSubjectStatus::Approved->value),
                'mentorSubjects.subject',
                'availabilitySlots',
            ])
            ->withCount([
                'mentoringRelationshipsAsMentor as active_mentees_count' => fn ($query) => $query->where('status', 'active'),
            ])
            ->where('participation_status', ParticipationStatus::Active->value)
            ->where('mentor_status', MentorStatus::Approved->value)
            ->where('is_accepting_requests', true)
            ->where('user_id', '!=', $viewer->user_id)
            ->whereHas('mentorSubjects', function ($query) use ($subjectFilter) {
                $query->where('status', MentorSubjectStatus::Approved->value);

                if ($subjectFilter) {
                    $query->where('curriculum_subject_id', $subjectFilter->id);
                }
            });

        $blockedIds = Block::query()
            ->where('blocker_id', $viewer->user_id)
            ->pluck('blocked_id')
            ->merge(
                Block::query()->where('blocked_id', $viewer->user_id)->pluck('blocker_id')
            )
            ->unique()
            ->values()
            ->all();

        if ($blockedIds !== []) {
            $query->whereNotIn('user_id', $blockedIds);
        }

        if (! empty($filters['region_id'])) {
            $query->where('region_id', $filters['region_id']);
        }

        if (! empty($filters['school_id'])) {
            $query->where('school_id', $filters['school_id']);
        }

        if (! empty($filters['programme_id'])) {
            $query->where('academic_programme_id', $filters['programme_id']);
        }

        if (! empty($filters['shs_level'])) {
            $query->where('shs_level', $filters['shs_level']);
        }

        if (! empty($filters['cross_school']) && $viewer->school_id) {
            $query->where(function ($query) use ($viewer) {
                $query->whereNull('school_id')
                    ->orWhere('school_id', '!=', $viewer->school_id);
            });
        }

        [$dayNumber, $timeRange] = $this->availability->windowsFor(
            $filters['day'] ?? null,
            $filters['time'] ?? null
        );

        if ($dayNumber || $timeRange) {
            $query->whereHas('availabilitySlots', function ($query) use ($dayNumber, $timeRange) {
                $query->where('is_active', true);

                if ($dayNumber) {
                    $query->where('day_of_week', $dayNumber);
                }

                if ($timeRange) {
                    $query->where('start_time', '<', $timeRange[1])
                        ->where('end_time', '>', $timeRange[0]);
                }
            });
        }

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('display_name', 'like', "%{$search}%")
                    ->orWhere('handle', 'like', "%{$search}%")
                    ->orWhereHas('school', fn ($query) => $query->where('name', 'like', "%{$search}%"));
            });
        }

        $candidates = $query->limit(150)->get()
            ->filter(fn (PeerProfile $mentor) => $mentor->active_mentees_count < max(1, $mentor->max_mentees))
            ->map(function (PeerProfile $mentor) use ($viewer, $focusSubject) {
                $mentor->setAttribute('match_score', $this->score($mentor, $viewer, $focusSubject));
                $mentor->setAttribute('match_subject', $focusSubject?->name);

                return $mentor;
            })
            ->sortByDesc(fn (PeerProfile $mentor) => (
                ((int) $mentor->match_score * 1000000)
                + ((int) round(((float) ($mentor->rating_avg ?? 0)) * 10000))
                + (int) $mentor->sessions_completed
            ))
            ->values();

        $page = Paginator::resolveCurrentPage();
        $perPage = 12;

        return new LengthAwarePaginator(
            $candidates->forPage($page, $perPage)->values(),
            $candidates->count(),
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => request()->query(),
            ]
        );
    }

    public function score(PeerProfile $mentor, PeerProfile $viewer, ?CurriculumSubject $subject): int
    {
        $score = 50;

        if ($subject && $mentor->mentorSubjects->contains('curriculum_subject_id', $subject->id)) {
            $score += 15;
        }

        if ($mentor->school_id && $viewer->school_id && (int) $mentor->school_id !== (int) $viewer->school_id) {
            $score += 20;
        } elseif (! $mentor->school_id || ! $viewer->school_id) {
            $score += 10;
        }

        if ($mentor->region_id && $mentor->region_id === $viewer->region_id) {
            $score += 10;
        }

        if ($mentor->academic_programme_id && $mentor->academic_programme_id === $viewer->academic_programme_id) {
            $score += 8;
        }

        if ($mentor->shs_level && $viewer->shs_level) {
            $score += $mentor->shs_level->rank() >= $viewer->shs_level->rank() ? 8 : 2;
        }

        if ($mentor->school_verification_status->isVerified()) {
            $score += 5;
        }

        $score += min(20, (int) round(((float) ($mentor->rating_avg ?? 0)) * 4));
        $score += min(5, (int) round(
            (($mentor->max_mentees - $mentor->active_mentees_count) / max(1, $mentor->max_mentees)) * 5
        ));

        if ($mentor->sessions_completed > 0) {
            $score += 3;
        }

        if ($viewer->availability_preferences && $mentor->availabilitySlots->isNotEmpty()) {
            if ($this->hasAvailabilityOverlap($mentor, $viewer)) {
                $score += 12;
            }
        }

        return $score;
    }

    public function resolveSubject(PeerProfile $viewer, mixed $subjectId): ?CurriculumSubject
    {
        if ($subjectId) {
            return CurriculumSubject::query()->where('is_active', true)->find($subjectId);
        }

        return $viewer->learningNeeds()->with('subject')->first()?->subject
            ?? $viewer->subjectInterests()->with('subject')->first()?->subject;
    }

    protected function hasAvailabilityOverlap(PeerProfile $mentor, PeerProfile $viewer): bool
    {
        $preferences = $viewer->availability_preferences ?? [];
        $days = $preferences['days'] ?? [];
        $times = $preferences['times'] ?? [];
        $dayNumbers = array_map(
            fn ($day) => MentorAvailabilityService::DAY_NUMBERS[$day] ?? null,
            $days
        );
        $dayNumbers = array_filter($dayNumbers);

        foreach ($mentor->availabilitySlots as $slot) {
            if (! in_array($slot->day_of_week, $dayNumbers, true)) {
                continue;
            }

            foreach ($times as $time) {
                [$start, $end] = MentorAvailabilityService::TIME_RANGES[$time] ?? [null, null];

                if ($start && substr((string) $slot->start_time, 0, 5) < $end
                    && substr((string) $slot->end_time, 0, 5) > $start) {
                    return true;
                }
            }
        }

        return false;
    }
}
