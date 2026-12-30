<?php

namespace App\Services\Peer;

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\SessionFormat;
use App\Enums\Peer\SessionRole;
use App\Enums\Peer\SessionStatus;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\SessionFeedback;
use App\Models\Peer\SessionMessage;
use App\Models\User;
use App\Notifications\Peer\SessionAwaitingConfirmation;
use App\Notifications\Peer\SessionCancelled;
use App\Notifications\Peer\SessionCompleted;
use App\Notifications\Peer\SessionScheduled;
use App\Support\Peer\ContentGuard;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MentoringSessionService
{
    public const DURATIONS = [30, 45, 60, 90];

    public function schedule(MentoringRelationship $relationship, User $creator, array $data): MentoringSession
    {
        if (! $relationship->isParticipant($creator)) {
            throw new AuthorizationException('Only the mentor or mentee can schedule this session.');
        }

        if ($relationship->status !== MentoringRelationshipStatus::Active) {
            throw ValidationException::withMessages([
                'session' => 'This mentoring relationship is not active.',
            ]);
        }

        if ($relationship->mentor?->peerProfile?->mentor_status !== MentorStatus::Approved) {
            throw ValidationException::withMessages([
                'session' => 'The mentor is not currently available for sessions.',
            ]);
        }

        $start = Carbon::parse($data['scheduled_start_at']);
        $duration = (int) ($data['duration_minutes'] ?? 60);
        $duration = in_array($duration, self::DURATIONS, true) ? $duration : 60;

        if ($start->isPast()) {
            throw ValidationException::withMessages([
                'scheduled_start_at' => 'Choose a future date and time for the session.',
            ]);
        }

        $end = $start->copy()->addMinutes($duration);

        $conflict = MentoringSession::query()
            ->whereIn('status', [
                SessionStatus::Scheduled->value,
                SessionStatus::AwaitingConfirmation->value,
            ])
            ->where(function ($query) use ($relationship) {
                $query->where('mentor_id', $relationship->mentor_id)
                    ->orWhereHas('participants', fn ($query) => $query->where('user_id', $relationship->mentee_id));
            })
            ->where('scheduled_start_at', '<', $end)
            ->where('scheduled_end_at', '>', $start)
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'scheduled_start_at' => 'That time overlaps another Peer Learning session. Choose a different time.',
            ]);
        }

        $session = DB::transaction(function () use ($relationship, $creator, $data, $start, $duration, $end) {
            $format = $data['format'] ?? $relationship->request?->preferred_format ?? SessionFormat::OneToOne->value;

            $session = MentoringSession::create([
                'relationship_id' => $relationship->id,
                'request_id' => $relationship->request_id,
                'mentor_id' => $relationship->mentor_id,
                'created_by' => $creator->id,
                'curriculum_subject_id' => $relationship->curriculum_subject_id,
                'title' => $data['title'],
                'agenda' => $data['agenda'] ?? null,
                'scheduled_start_at' => $start,
                'scheduled_end_at' => $end,
                'duration_minutes' => $duration,
                'format' => $format,
                'status' => SessionStatus::Scheduled,
            ]);

            $session->participants()->create([
                'user_id' => $relationship->mentor_id,
                'role' => SessionRole::Mentor,
            ]);

            $session->participants()->create([
                'user_id' => $relationship->mentee_id,
                'role' => SessionRole::Mentee,
            ]);

            return $session->load(['mentor.peerProfile', 'participants.user', 'subject']);
        });

        $this->notifyParticipants($session, new SessionScheduled($session));

        return $session;
    }

    public function markComplete(MentoringSession $session, User $mentor): void
    {
        if (! $session->isMentor($mentor)) {
            throw new AuthorizationException('Only the session mentor can mark it complete.');
        }

        if ($session->status !== SessionStatus::Scheduled) {
            throw ValidationException::withMessages([
                'session' => 'This session cannot be marked complete in its current state.',
            ]);
        }

        if ($session->scheduled_start_at->isFuture()) {
            throw ValidationException::withMessages([
                'session' => 'You can mark the session complete after its scheduled start time.',
            ]);
        }

        $session->update([
            'mentor_confirmed_at' => now(),
            'status' => SessionStatus::AwaitingConfirmation,
        ]);

        $session->participants()
            ->where('user_id', $mentor->id)
            ->update(['attended' => true, 'joined_at' => now()]);

        foreach ($session->participants()->where('role', SessionRole::Mentee->value)->with('user')->get() as $participant) {
            $participant->user?->notify(new SessionAwaitingConfirmation($session));
        }
    }

    public function confirm(MentoringSession $session, User $mentee): void
    {
        $isMentee = $session->participants()
            ->where('user_id', $mentee->id)
            ->where('role', SessionRole::Mentee->value)
            ->exists();

        if (! $isMentee) {
            throw new AuthorizationException('Only a session mentee can confirm attendance.');
        }

        if ($session->status !== SessionStatus::AwaitingConfirmation) {
            throw ValidationException::withMessages([
                'session' => 'This session is not waiting for confirmation.',
            ]);
        }

        DB::transaction(function () use ($session, $mentee) {
            $session->update([
                'mentee_confirmed_at' => now(),
                'completed_at' => now(),
                'status' => SessionStatus::Completed,
            ]);

            $session->participants()
                ->where('user_id', $mentee->id)
                ->update(['attended' => true, 'joined_at' => now()]);

            $mentorProfile = $session->mentor?->peerProfile;

            if ($mentorProfile) {
                $mentorProfile->increment('sessions_completed');
            }
        });

        $session->mentor?->notify(new SessionCompleted($session->fresh()));

        app(RewardService::class)->award(
            $session->mentor,
            'session_completed_mentor',
            $session,
            'Completed mentoring session: '.$session->title
        );
        app(RewardService::class)->award(
            $mentee,
            'session_completed_mentee',
            $session,
            'Confirmed mentoring session: '.$session->title
        );

        app(LearningGoalService::class)->refreshForUser($session->mentor);
        app(LearningGoalService::class)->refreshForUser($mentee);
    }

    public function autoCompleteStale(): int
    {
        $sessions = MentoringSession::query()
            ->where('status', SessionStatus::AwaitingConfirmation->value)
            ->whereNotNull('mentor_confirmed_at')
            ->where('mentor_confirmed_at', '<=', now()->subHours(72))
            ->get();

        foreach ($sessions as $session) {
            DB::transaction(function () use ($session) {
                $session->update([
                    'completed_at' => now(),
                    'status' => SessionStatus::Completed,
                ]);

                $session->mentor?->peerProfile?->increment('sessions_completed');
            });
        }

        return $sessions->count();
    }

    public function cancel(MentoringSession $session, User $actor, ?string $reason = null): void
    {
        if (! $session->isParticipant($actor)) {
            throw new AuthorizationException('Only session participants can cancel this session.');
        }

        if (! $session->status->isOpen()) {
            throw ValidationException::withMessages([
                'session' => 'This session cannot be cancelled in its current state.',
            ]);
        }

        $session->update([
            'status' => SessionStatus::Cancelled,
            'cancelled_by' => $actor->id,
            'cancellation_reason' => $reason,
        ]);

        $session->load('participants.user');
        $recipients = $session->participants
            ->pluck('user')
            ->filter(fn (?User $user) => $user && $user->id !== $actor->id);

        foreach ($recipients as $recipient) {
            $recipient->notify(new SessionCancelled($session));
        }
    }

    public function postMessage(MentoringSession $session, User $sender, string $body): SessionMessage
    {
        if (! $session->isParticipant($sender)) {
            throw new AuthorizationException('Only session participants can post messages.');
        }

        if (! $session->status->isOpen()) {
            throw ValidationException::withMessages([
                'message' => 'This session is closed. Messages are read-only.',
            ]);
        }

        $reason = app(ContentGuard::class)->reason($body);

        if ($reason) {
            throw ValidationException::withMessages([
                'body' => $reason,
            ]);
        }

        $message = SessionMessage::create([
            'session_id' => $session->id,
            'sender_id' => $sender->id,
            'body' => $body,
            'type' => 'text',
            'moderated_status' => 'visible',
        ]);

        $session->participants()
            ->where('user_id', $sender->id)
            ->update(['attended' => true, 'joined_at' => now()]);

        return $message;
    }

    public function feedback(MentoringSession $session, User $author, array $data): SessionFeedback
    {
        if (! $session->isParticipant($author)) {
            throw new AuthorizationException('Only session participants can leave feedback.');
        }

        if ($session->status !== SessionStatus::Completed) {
            throw ValidationException::withMessages([
                'feedback' => 'Feedback is available after a session is confirmed as completed.',
            ]);
        }

        if ($session->hasFeedbackFrom($author)) {
            throw ValidationException::withMessages([
                'feedback' => 'You have already left feedback for this session.',
            ]);
        }

        $role = $session->participantRole($author);

        if (! $role) {
            throw new AuthorizationException('You are not a participant in this session.');
        }

        if ($role === SessionRole::Mentee && empty($data['rating'])) {
            throw ValidationException::withMessages([
                'rating' => 'Please rate the mentoring session before submitting feedback.',
            ]);
        }

        $feedback = DB::transaction(function () use ($session, $author, $data, $role) {
            $feedback = SessionFeedback::create([
                'session_id' => $session->id,
                'author_id' => $author->id,
                'role' => $role,
                'rating' => $data['rating'] ?? null,
                'helpful' => $data['helpful'] ?? null,
                'comments' => $data['comments'] ?? null,
            ]);

            if ($role === SessionRole::Mentee && ! empty($data['rating'])) {
                $this->refreshMentorRating($session->mentor_id);
            }

            return $feedback;
        });

        app(RewardService::class)->award(
            $author,
            'feedback_given',
            $session,
            'Feedback submitted for: '.$session->title
        );
        app(LearningGoalService::class)->refreshForUser($author);

        return $feedback;
    }

    public function cancelFutureForMentor(User $mentor, string $reason): int
    {
        $sessions = MentoringSession::query()
            ->where('mentor_id', $mentor->id)
            ->whereIn('status', [
                SessionStatus::Scheduled->value,
                SessionStatus::AwaitingConfirmation->value,
            ])
            ->get();

        foreach ($sessions as $session) {
            $this->cancel($session, $mentor, $reason);
        }

        return $sessions->count();
    }

    /**
     * Cancel all future sessions involving a user, used when an administrator
     * restricts or suspends an account. No participant permission check is
     * performed because this is a system moderation action.
     */
    public function cancelFutureForUser(User $user, string $reason): int
    {
        $sessions = MentoringSession::query()
            ->with('participants.user')
            ->whereIn('status', [
                SessionStatus::Scheduled->value,
                SessionStatus::AwaitingConfirmation->value,
            ])
            ->where(function ($query) use ($user) {
                $query->where('mentor_id', $user->id)
                    ->orWhereHas('participants', fn ($query) => $query->where('user_id', $user->id));
            })
            ->get();

        foreach ($sessions as $session) {
            $session->update([
                'status' => SessionStatus::Cancelled,
                'cancelled_by' => null,
                'cancellation_reason' => $reason,
            ]);

            foreach ($session->participants as $participant) {
                $participant->user?->notify(new SessionCancelled($session));
            }
        }

        return $sessions->count();
    }

    public function upcomingForProfile(PeerProfile $profile, int $limit = 5): Collection
    {
        return MentoringSession::query()
            ->with(['mentor.peerProfile', 'subject', 'participants.user.peerProfile'])
            ->whereIn('status', [
                SessionStatus::Scheduled->value,
                SessionStatus::AwaitingConfirmation->value,
            ])
            ->where(function ($query) use ($profile) {
                $query->where('mentor_id', $profile->user_id)
                    ->orWhereHas('participants', fn ($query) => $query->where('user_id', $profile->user_id));
            })
            ->orderBy('scheduled_start_at')
            ->limit($limit)
            ->get();
    }

    public function recentForProfile(PeerProfile $profile, int $limit = 5): Collection
    {
        return MentoringSession::query()
            ->with(['mentor.peerProfile', 'subject'])
            ->where('status', SessionStatus::Completed->value)
            ->where(function ($query) use ($profile) {
                $query->where('mentor_id', $profile->user_id)
                    ->orWhereHas('participants', fn ($query) => $query->where('user_id', $profile->user_id));
            })
            ->orderByDesc('completed_at')
            ->limit($limit)
            ->get();
    }

    protected function notifyParticipants(MentoringSession $session, object $notification): void
    {
        $users = $session->participants()->with('user')->get()->pluck('user')->filter();

        foreach ($users as $user) {
            $user->notify($notification);
        }
    }

    protected function refreshMentorRating(int $mentorId): void
    {
        $ratings = SessionFeedback::query()
            ->where('role', SessionRole::Mentee->value)
            ->whereNotNull('rating')
            ->whereHas('session', fn ($query) => $query->where('mentor_id', $mentorId))
            ->pluck('rating');

        if ($ratings->isEmpty()) {
            return;
        }

        User::query()->find($mentorId)?->peerProfile?->update([
            'rating_avg' => round((float) $ratings->avg(), 2),
            'rating_count' => $ratings->count(),
        ]);
    }
}
