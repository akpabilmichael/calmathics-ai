<?php

namespace App\Services\Peer;

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Enums\Peer\MentoringRequestStatus;
use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\MentorSubjectStatus;
use App\Models\CurriculumSubject;
use App\Models\Peer\Block;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\MentoringRequest;
use App\Models\Peer\MentorSubject;
use App\Models\Peer\PeerProfile;
use App\Models\User;
use App\Notifications\Peer\MentoringRequestAnswered;
use App\Notifications\Peer\MentoringRequestReceived;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MentoringRequestService
{
    public function __construct(protected PeerSettings $settings) {}

    public function create(
        PeerProfile $mentee,
        PeerProfile $mentor,
        CurriculumSubject $subject,
        array $data
    ): MentoringRequest {
        if ($mentee->isTeacherSupporter() || ! $mentee->participation_status->canParticipate()) {
            throw ValidationException::withMessages([
                'request' => 'Your Peer Learning participation must be active to request a mentor.',
            ]);
        }

        if ($mentor->mentor_status !== MentorStatus::Approved || ! $mentor->is_accepting_requests) {
            throw ValidationException::withMessages([
                'mentor' => 'This mentor is not currently accepting requests.',
            ]);
        }

        if ($mentee->user_id === $mentor->user_id) {
            throw ValidationException::withMessages([
                'mentor' => 'You cannot request mentoring from yourself.',
            ]);
        }

        if ($this->blocked($mentee->user_id, $mentor->user_id)) {
            throw ValidationException::withMessages([
                'mentor' => 'This mentor is not available to you.',
            ]);
        }

        $approved = MentorSubject::query()
            ->where('user_id', $mentor->user_id)
            ->where('curriculum_subject_id', $subject->id)
            ->where('status', MentorSubjectStatus::Approved->value)
            ->exists();

        if (! $approved) {
            throw ValidationException::withMessages([
                'subject_id' => 'This mentor is not approved in the selected subject.',
            ]);
        }

        $duplicate = MentoringRequest::query()
            ->where('mentee_id', $mentee->user_id)
            ->where('mentor_id', $mentor->user_id)
            ->where('curriculum_subject_id', $subject->id)
            ->where('status', MentoringRequestStatus::Pending->value)
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'mentor' => 'You already have a pending request with this mentor for this subject.',
            ]);
        }

        $active = MentoringRelationship::query()
            ->where('mentee_id', $mentee->user_id)
            ->where('mentor_id', $mentor->user_id)
            ->where('curriculum_subject_id', $subject->id)
            ->where('status', MentoringRelationshipStatus::Active->value)
            ->exists();

        if ($active) {
            throw ValidationException::withMessages([
                'mentor' => 'You already have an active mentoring relationship in this subject.',
            ]);
        }

        $request = MentoringRequest::create([
            'mentee_id' => $mentee->user_id,
            'mentor_id' => $mentor->user_id,
            'curriculum_subject_id' => $subject->id,
            'topic' => $data['topic'],
            'message' => $data['message'],
            'preferred_format' => $data['preferred_format'] ?? 'one_to_one',
            'preferred_times' => ['note' => $data['preferred_times'] ?? null],
            'status' => MentoringRequestStatus::Pending,
        ]);

        $request->load(['mentee.peerProfile', 'mentor.peerProfile', 'subject']);

        $mentor->user?->notify(new MentoringRequestReceived($request));

        return $request;
    }

    public function accept(MentoringRequest $request, User $mentor): MentoringRelationship
    {
        if ((int) $request->mentor_id !== (int) $mentor->id) {
            throw new AuthorizationException('Only the requested mentor can accept this request.');
        }

        $relationship = DB::transaction(function () use ($request, $mentor) {
            $locked = MentoringRequest::query()->lockForUpdate()->findOrFail($request->id);

            if ($locked->status !== MentoringRequestStatus::Pending) {
                throw ValidationException::withMessages([
                    'request' => 'This request has already been answered.',
                ]);
            }

            if ($this->blocked($locked->mentee_id, $locked->mentor_id)) {
                throw ValidationException::withMessages([
                    'request' => 'This request cannot be accepted because one participant has blocked the other.',
                ]);
            }

            $menteeProfile = $locked->mentee?->peerProfile;

            if (! $menteeProfile || ! $menteeProfile->participation_status->canParticipate()) {
                throw ValidationException::withMessages([
                    'request' => 'This student is not currently able to take part in mentoring.',
                ]);
            }

            $mentorProfile = $mentor->peerProfile;

            if (! $mentorProfile) {
                throw ValidationException::withMessages([
                    'request' => 'Your mentor profile is not available.',
                ]);
            }

            if ($mentorProfile->mentor_status !== MentorStatus::Approved || ! $mentorProfile->is_accepting_requests) {
                throw ValidationException::withMessages([
                    'request' => 'You are not currently accepting mentoring requests.',
                ]);
            }

            $subjectApproved = MentorSubject::query()
                ->where('user_id', $mentor->id)
                ->where('curriculum_subject_id', $locked->curriculum_subject_id)
                ->where('status', MentorSubjectStatus::Approved->value)
                ->exists();

            if (! $subjectApproved) {
                throw ValidationException::withMessages([
                    'request' => 'You are no longer approved in this subject.',
                ]);
            }

            $activeCount = MentoringRelationship::query()
                ->where('mentor_id', $mentor->id)
                ->where('status', MentoringRelationshipStatus::Active->value)
                ->count();

            if ($activeCount >= max(1, $mentorProfile->max_mentees)) {
                throw ValidationException::withMessages([
                    'request' => 'You have reached your current mentee limit. Complete or end a relationship before accepting another request.',
                ]);
            }

            $duplicate = MentoringRelationship::query()
                ->where('mentee_id', $locked->mentee_id)
                ->where('mentor_id', $locked->mentor_id)
                ->where('curriculum_subject_id', $locked->curriculum_subject_id)
                ->where('status', MentoringRelationshipStatus::Active->value)
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'request' => 'An active mentoring relationship already exists for this subject.',
                ]);
            }

            $relationship = MentoringRelationship::create([
                'mentor_id' => $locked->mentor_id,
                'mentee_id' => $locked->mentee_id,
                'curriculum_subject_id' => $locked->curriculum_subject_id,
                'request_id' => $locked->id,
                'status' => MentoringRelationshipStatus::Active,
                'started_at' => now(),
            ]);

            $locked->update([
                'status' => MentoringRequestStatus::Accepted,
                'responded_at' => now(),
            ]);

            return $relationship->load(['mentor.peerProfile', 'mentee.peerProfile', 'subject']);
        });

        $request->mentee?->notify(new MentoringRequestAnswered($request->fresh(['mentor.peerProfile', 'subject']), true));

        return $relationship;
    }

    public function decline(MentoringRequest $request, User $mentor, ?string $reason = null): void
    {
        if ((int) $request->mentor_id !== (int) $mentor->id) {
            throw new AuthorizationException('Only the requested mentor can decline this request.');
        }

        if ($request->status !== MentoringRequestStatus::Pending) {
            throw ValidationException::withMessages([
                'request' => 'This request has already been answered.',
            ]);
        }

        $request->update([
            'status' => MentoringRequestStatus::Declined,
            'responded_at' => now(),
            'decline_reason' => $reason,
        ]);

        $request->mentee?->notify(new MentoringRequestAnswered($request->fresh(['mentor.peerProfile', 'subject']), false));
    }

    public function cancel(MentoringRequest $request, User $mentee): void
    {
        if ((int) $request->mentee_id !== (int) $mentee->id) {
            throw new AuthorizationException('Only the requesting mentee can cancel this request.');
        }

        if ($request->status !== MentoringRequestStatus::Pending) {
            throw ValidationException::withMessages([
                'request' => 'Only pending requests can be cancelled.',
            ]);
        }

        $request->update([
            'status' => MentoringRequestStatus::Cancelled,
            'responded_at' => now(),
        ]);
    }

    public function expireOld(): int
    {
        $days = max(1, (int) $this->settings->get('request_expiry_days', 7));

        return MentoringRequest::query()
            ->where('status', MentoringRequestStatus::Pending->value)
            ->where('created_at', '<', now()->subDays($days))
            ->update([
                'status' => MentoringRequestStatus::Expired->value,
                'responded_at' => now(),
            ]);
    }

    protected function blocked(int $firstUserId, int $secondUserId): bool
    {
        return Block::query()
            ->where(function ($query) use ($firstUserId, $secondUserId) {
                $query->where('blocker_id', $firstUserId)
                    ->where('blocked_id', $secondUserId);
            })
            ->orWhere(function ($query) use ($firstUserId, $secondUserId) {
                $query->where('blocker_id', $secondUserId)
                    ->where('blocked_id', $firstUserId);
            })
            ->exists();
    }
}
