<?php

namespace App\Services\Peer;

use App\Enums\Peer\MentorApplicationStatus;
use App\Enums\Peer\MentorApplicationSubjectStatus;
use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\MentorSubjectStatus;
use App\Models\Peer\MentorApplication;
use App\Models\Peer\MentorApplicationSubject;
use App\Models\Peer\MentorSubject;
use App\Models\Peer\PeerProfile;
use App\Models\User;
use App\Notifications\Peer\MentorApplicationDecision;
use App\Notifications\Peer\MentorApplicationSubmitted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class MentorApplicationService
{
    public function __construct(
        protected MentorAvailabilityService $availability,
        protected PeerSettings $settings
    ) {}

    public function submit(User $user, PeerProfile $profile, array $data): MentorApplication
    {
        if (! $profile->participation_status->canParticipate()) {
            throw ValidationException::withMessages([
                'application' => 'Your Peer Learning participation must be active before you apply.',
            ]);
        }

        if ($profile->mentor_status === MentorStatus::Approved) {
            throw ValidationException::withMessages([
                'application' => 'You are already an approved mentor.',
            ]);
        }

        $existing = MentorApplication::query()->where('user_id', $user->id)->first();

        if ($existing && $existing->status === MentorApplicationStatus::Approved) {
            throw ValidationException::withMessages([
                'application' => 'You are already an approved mentor.',
            ]);
        }

        if ($existing && $existing->status->isOpen()) {
            throw ValidationException::withMessages([
                'application' => 'Your mentor application is already under review.',
            ]);
        }

        $subjectIds = collect($data['subjects'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($subjectIds->isEmpty()) {
            throw ValidationException::withMessages([
                'subjects' => 'Choose at least one subject you can support.',
            ]);
        }

        $application = DB::transaction(function () use ($user, $profile, $data, $existing, $subjectIds) {
            $availability = [
                'days' => array_values($data['availability_days'] ?? []),
                'times' => array_values($data['availability_times'] ?? []),
            ];

            $attributes = [
                'peer_profile_id' => $profile->id,
                'motivation' => $data['motivation'] ?? null,
                'academic_strengths' => $data['academic_strengths'] ?? null,
                'experience' => $data['experience'] ?? null,
                'availability' => $availability,
                'status' => MentorApplicationStatus::Submitted,
                'assessment_method' => null,
                'assessment_score' => null,
                'assessment_passed' => null,
                'reviewed_by' => null,
                'reviewed_at' => null,
                'decision_notes' => null,
                'rejection_reason' => null,
                'submitted_at' => now(),
            ];

            if ($existing) {
                $existing->update(array_merge($attributes, [
                    'attempts' => $existing->attempts + 1,
                ]));
                $existing->subjects()->delete();
                $application = $existing;
            } else {
                $application = MentorApplication::create(array_merge($attributes, [
                    'user_id' => $user->id,
                ]));
            }

            foreach ($subjectIds as $subjectId) {
                $application->subjects()->create([
                    'curriculum_subject_id' => $subjectId,
                    'status' => MentorApplicationSubjectStatus::Requested,
                ]);
            }

            $profile->update([
                'mentor_status' => MentorStatus::Applicant,
                'last_active_at' => now(),
            ]);

            return $application->fresh(['user', 'profile', 'subjects.subject']);
        });

        Notification::send(
            User::query()->where('role', 'admin')->get(),
            new MentorApplicationSubmitted($application)
        );

        return $application;
    }

    /**
     * Record an automatically scored quiz for one application subject.
     */
    public function recordAutoAssessment(
        MentorApplicationSubject $applicationSubject,
        float $percent,
        bool $passed
    ): void {
        DB::transaction(function () use ($applicationSubject, $percent, $passed) {
            $applicationSubject->update([
                'status' => MentorApplicationSubjectStatus::AssessmentCompleted,
                'method' => 'auto_quiz',
                'score' => $percent,
                'assessed_at' => now(),
                'notes' => $passed
                    ? 'Automatically scored subject assessment passed.'
                    : 'Automatically scored subject assessment did not meet the pass mark.',
            ]);

            $application = $applicationSubject->application;
            $scores = $application->subjects()->whereNotNull('score')->pluck('score');
            $average = $scores->isEmpty() ? null : round((float) $scores->avg(), 2);

            $application->update([
                'status' => MentorApplicationStatus::UnderReview,
                'assessment_method' => 'auto_quiz',
                'assessment_score' => $average,
                'assessment_passed' => $scores->isNotEmpty() && $scores->every(fn ($score) => (float) $score >= 70),
            ]);

            $application->profile?->update([
                'mentor_status' => MentorStatus::Assessment,
            ]);
        });
    }

    public function approveSubject(
        MentorApplication $application,
        MentorApplicationSubject $applicationSubject,
        User $admin,
        array $data
    ): void {
        if ((int) $applicationSubject->peer_mentor_application_id !== (int) $application->id) {
            throw ValidationException::withMessages([
                'subject' => 'That subject does not belong to this application.',
            ]);
        }

        $profile = $application->profile;

        if (! $profile) {
            throw ValidationException::withMessages([
                'application' => 'This application has no participation profile.',
            ]);
        }

        if ($this->settings->get('school_verification_required_for_mentors', true)
            && ! $profile->school_verification_status->isVerified()
            && ! ($data['override_school_verification'] ?? false)) {
            throw ValidationException::withMessages([
                'override_school_verification' => 'Verify the student\'s school first, or explicitly override the school-verification requirement.',
            ]);
        }

        DB::transaction(function () use ($application, $applicationSubject, $admin, $data, $profile) {
            $applicationSubject->update([
                'status' => MentorApplicationSubjectStatus::Approved,
                'method' => $applicationSubject->method ?: 'manual',
                'score' => $data['score'] ?? $applicationSubject->score,
                'assessed_by' => $admin->id,
                'assessed_at' => now(),
                'notes' => $data['notes'] ?? $applicationSubject->notes,
            ]);

            $mentorSubject = MentorSubject::updateOrCreate(
                [
                    'user_id' => $application->user_id,
                    'curriculum_subject_id' => $applicationSubject->curriculum_subject_id,
                ],
                [
                    'peer_profile_id' => $profile->id,
                    'status' => MentorSubjectStatus::Approved,
                    'application_subject_id' => $applicationSubject->id,
                    'approved_by' => $admin->id,
                    'approved_at' => now(),
                    'revoked_at' => null,
                    'notes' => $data['notes'] ?? null,
                ]
            );

            $application->update([
                'status' => MentorApplicationStatus::Approved,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
                'decision_notes' => $data['notes'] ?? $application->decision_notes,
                'rejection_reason' => null,
            ]);

            $profile->update([
                'mentor_status' => MentorStatus::Approved,
                'approved_at' => $profile->approved_at ?? now(),
                'suspended_at' => null,
                'is_accepting_requests' => true,
                'max_mentees' => $profile->max_mentees ?: (int) $this->settings->get('default_max_mentees', 5),
                'mentor_headline' => $profile->mentor_headline ?: 'Peer mentor in '.$mentorSubject->subject?->name,
                'mentor_bio' => $profile->mentor_bio ?: $application->academic_strengths,
            ]);

            $availability = $application->availability ?? [];

            if (! empty($availability['days']) && ! empty($availability['times'])) {
                $this->availability->sync(
                    $profile,
                    $availability['days'],
                    $availability['times']
                );
            }
        });

        $application->user?->notify(new MentorApplicationDecision($application->fresh(), true));
    }

    public function rejectSubject(
        MentorApplication $application,
        MentorApplicationSubject $applicationSubject,
        User $admin,
        array $data
    ): void {
        if ((int) $applicationSubject->peer_mentor_application_id !== (int) $application->id) {
            throw ValidationException::withMessages([
                'subject' => 'That subject does not belong to this application.',
            ]);
        }

        $rejectedOverall = DB::transaction(function () use ($application, $applicationSubject, $admin, $data) {
            $applicationSubject->update([
                'status' => MentorApplicationSubjectStatus::Rejected,
                'assessed_by' => $admin->id,
                'assessed_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            MentorSubject::query()
                ->where('user_id', $application->user_id)
                ->where('curriculum_subject_id', $applicationSubject->curriculum_subject_id)
                ->update([
                    'status' => MentorSubjectStatus::Revoked->value,
                    'revoked_at' => now(),
                    'notes' => $data['notes'] ?? null,
                ]);

            $remaining = $application->subjects()
                ->whereIn('status', [
                    MentorApplicationSubjectStatus::Requested->value,
                    MentorApplicationSubjectStatus::AssessmentPending->value,
                    MentorApplicationSubjectStatus::AssessmentCompleted->value,
                    MentorApplicationSubjectStatus::Approved->value,
                ])
                ->count();

            $approved = $application->subjects()
                ->where('status', MentorApplicationSubjectStatus::Approved->value)
                ->count();

            if ($approved > 0) {
                $application->update([
                    'status' => MentorApplicationStatus::Approved,
                    'reviewed_by' => $admin->id,
                    'reviewed_at' => now(),
                    'decision_notes' => $data['notes'] ?? $application->decision_notes,
                ]);

                return false;
            }

            if ($remaining > 0) {
                $application->update([
                    'status' => MentorApplicationStatus::UnderReview,
                    'reviewed_by' => $admin->id,
                    'reviewed_at' => now(),
                    'decision_notes' => $data['notes'] ?? $application->decision_notes,
                ]);

                $application->profile?->update([
                    'mentor_status' => MentorStatus::Assessment,
                    'is_accepting_requests' => false,
                ]);

                return false;
            }

            if ($remaining === 0) {
                $application->update([
                    'status' => MentorApplicationStatus::Rejected,
                    'reviewed_by' => $admin->id,
                    'reviewed_at' => now(),
                    'rejection_reason' => $data['notes'] ?? 'No requested subjects met the mentor assessment requirements.',
                ]);

                $application->profile?->update([
                    'mentor_status' => MentorStatus::Rejected,
                    'is_accepting_requests' => false,
                ]);

                return true;
            }

            return false;
        });

        if ($rejectedOverall) {
            $application->user?->notify(new MentorApplicationDecision($application->fresh(), false));
        }
    }

    public function withdraw(MentorApplication $application, PeerProfile $profile): void
    {
        if (! $application->status->isOpen()) {
            return;
        }

        DB::transaction(function () use ($application, $profile) {
            $application->update([
                'status' => MentorApplicationStatus::Withdrawn,
            ]);

            $profile->update([
                'mentor_status' => MentorStatus::None,
                'is_accepting_requests' => false,
            ]);
        });
    }

    public function changeMentorStatus(PeerProfile $profile, MentorStatus $status, User $admin, string $reason): void
    {
        DB::transaction(function () use ($profile, $status, $admin, $reason) {
            $subjectStatus = match ($status) {
                MentorStatus::Approved => MentorSubjectStatus::Approved,
                MentorStatus::Suspended => MentorSubjectStatus::Suspended,
                default => MentorSubjectStatus::Revoked,
            };

            if ($status === MentorStatus::Approved) {
                $profile->mentorSubjects()
                    ->whereIn('status', [
                        MentorSubjectStatus::Suspended->value,
                        MentorSubjectStatus::Revoked->value,
                    ])
                    ->update([
                        'status' => MentorSubjectStatus::Approved->value,
                        'revoked_at' => null,
                    ]);
            } else {
                $profile->mentorSubjects()->update([
                    'status' => $subjectStatus->value,
                    'revoked_at' => $status === MentorStatus::Revoked ? now() : null,
                    'notes' => $reason,
                ]);
            }

            $profile->update([
                'mentor_status' => $status,
                'is_accepting_requests' => $status === MentorStatus::Approved,
                'suspended_at' => $status === MentorStatus::Suspended ? now() : null,
                'approved_at' => $status === MentorStatus::Approved ? ($profile->approved_at ?? now()) : $profile->approved_at,
            ]);

            if ($status !== MentorStatus::Approved) {
                $profile->mentorApplication?->update([
                    'decision_notes' => $reason,
                    'reviewed_by' => $admin->id,
                    'reviewed_at' => now(),
                ]);
            }
        });
    }

    public function applicationFor(User $user): ?MentorApplication
    {
        return MentorApplication::query()
            ->with(['subjects.subject', 'reviewer'])
            ->where('user_id', $user->id)
            ->first();
    }
}
