<?php

namespace App\Services\Peer;

use App\Enums\Peer\ReportCategory;
use App\Enums\Peer\ReportPriority;
use App\Enums\Peer\ReportStatus;
use App\Models\Peer\Answer;
use App\Models\Peer\Comment;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\Question;
use App\Models\Peer\Report;
use App\Models\Peer\SessionMessage;
use App\Models\Peer\StudyGroup;
use App\Models\Peer\StudyGroupPost;
use App\Models\User;
use App\Notifications\Peer\ContentModerated;
use App\Notifications\Peer\ReportSubmitted;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class PeerReportService
{
    /**
     * Report a user, a mentoring session or a session message.
     */
    public function create(User $reporter, array $data): Report
    {
        [$type, $target, $reportedUserId] = $this->resolveTarget($reporter, $data);

        $duplicate = Report::query()
            ->where('reporter_id', $reporter->id)
            ->where('reportable_type', $type)
            ->where('reportable_id', $target->getKey())
            ->open()
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'report' => 'You already have an open report for this item.',
            ]);
        }

        $category = ReportCategory::from($data['category']);

        $report = DB::transaction(function () use ($reporter, $data, $type, $target, $reportedUserId, $category) {
            return Report::create([
                'reporter_id' => $reporter->id,
                'reported_user_id' => $reportedUserId,
                'reportable_type' => $type,
                'reportable_id' => $target->getKey(),
                'category' => $category,
                'details' => $data['details'] ?? null,
                'status' => ReportStatus::Open,
                'priority' => $category->isUrgent() ? ReportPriority::Urgent : ReportPriority::Normal,
            ]);
        });

        Notification::send(
            User::query()->where('role', 'admin')->get(),
            new ReportSubmitted($report)
        );

        return $report;
    }

    public function resolve(Report $report, User $admin, string $decision, ?string $notes = null): void
    {
        if (! in_array($decision, ['resolved', 'dismissed'], true)) {
            throw ValidationException::withMessages([
                'decision' => 'Choose resolved or dismissed.',
            ]);
        }

        if (! $report->status->isOpen()) {
            throw ValidationException::withMessages([
                'report' => 'This report has already been closed.',
            ]);
        }

        $report->update([
            'status' => ReportStatus::from($decision),
            'resolved_by' => $admin->id,
            'resolved_at' => now(),
            'resolution_notes' => $notes,
        ]);
    }

    public function markReviewing(Report $report, User $admin): void
    {
        if ($report->status === ReportStatus::Open) {
            $report->update([
                'status' => ReportStatus::Reviewing,
            ]);
        }
    }

    public function hideMessage(SessionMessage $message, User $admin, ?string $reason = null): void
    {
        $message->update([
            'moderated_status' => 'hidden',
            'hidden_by' => $admin->id,
            'hidden_at' => now(),
        ]);

        $message->sender?->notify(new ContentModerated($message, $reason));
    }

    /**
     * @return array{0:string,1:object,2:?int}
     */
    protected function resolveTarget(User $reporter, array $data): array
    {
        $type = $data['reportable_type'];

        if ($type === 'user') {
            $target = User::query()->find($data['reportable_id']);

            if (! $target) {
                throw ValidationException::withMessages(['report' => 'That student could not be found.']);
            }

            if ($target->id === $reporter->id) {
                throw ValidationException::withMessages(['report' => 'You cannot report yourself.']);
            }

            return [User::class, $target, $target->id];
        }

        if ($type === 'session') {
            $target = MentoringSession::query()->with('participants')->find($data['reportable_id']);

            if (! $target || ! $target->isParticipant($reporter)) {
                throw new AuthorizationException('You can only report a session you took part in.');
            }

            $otherId = $target->participants
                ->pluck('user_id')
                ->merge([$target->mentor_id])
                ->unique()
                ->first(fn ($id) => (int) $id !== $reporter->id);

            return [MentoringSession::class, $target, $otherId];
        }

        if ($type === 'message') {
            $target = SessionMessage::query()->with('session.participants')->find($data['reportable_id']);

            if (! $target || ! $target->session || ! $target->session->isParticipant($reporter)) {
                throw new AuthorizationException('You can only report messages in sessions you took part in.');
            }

            if ((int) $target->sender_id === $reporter->id) {
                throw ValidationException::withMessages(['report' => 'You cannot report your own message.']);
            }

            return [SessionMessage::class, $target, $target->sender_id];
        }

        if ($type === 'group') {
            $target = StudyGroup::query()->find($data['reportable_id']);

            if (! $target || (! $target->isMember($reporter) && ! $target->isOwner($reporter))) {
                throw new AuthorizationException('You can only report a study group you belong to.');
            }

            if ((int) $target->owner_id === $reporter->id) {
                throw ValidationException::withMessages(['report' => 'You cannot report your own study group.']);
            }

            return [StudyGroup::class, $target, $target->owner_id];
        }

        if ($type === 'group_post') {
            $target = StudyGroupPost::query()->with('group')->find($data['reportable_id']);

            if (! $target || ! $target->group?->isMember($reporter)) {
                throw new AuthorizationException('You can only report posts in groups you belong to.');
            }

            if ((int) $target->author_id === $reporter->id) {
                throw ValidationException::withMessages(['report' => 'You cannot report your own post.']);
            }

            return [StudyGroupPost::class, $target, $target->author_id];
        }

        if ($type === 'question') {
            $target = Question::query()->find($data['reportable_id']);

            if (! $target) {
                throw ValidationException::withMessages(['report' => 'That question could not be found.']);
            }

            if ((int) $target->user_id === $reporter->id) {
                throw ValidationException::withMessages(['report' => 'You cannot report your own question.']);
            }

            return [Question::class, $target, $target->user_id];
        }

        if ($type === 'answer') {
            $target = Answer::query()->find($data['reportable_id']);

            if (! $target) {
                throw ValidationException::withMessages(['report' => 'That answer could not be found.']);
            }

            if ((int) $target->user_id === $reporter->id) {
                throw ValidationException::withMessages(['report' => 'You cannot report your own answer.']);
            }

            return [Answer::class, $target, $target->user_id];
        }

        if ($type === 'comment') {
            $target = Comment::query()->with('commentable')->find($data['reportable_id']);

            if (! $target) {
                throw ValidationException::withMessages(['report' => 'That comment could not be found.']);
            }

            if ((int) $target->user_id === $reporter->id) {
                throw ValidationException::withMessages(['report' => 'You cannot report your own comment.']);
            }

            if ($target->commentable instanceof StudyGroupPost
                && ! $target->commentable->group?->isMember($reporter)) {
                throw new AuthorizationException('You can only report comments in groups you belong to.');
            }

            return [Comment::class, $target, $target->user_id];
        }

        throw ValidationException::withMessages(['report' => 'That report type is not supported.']);
    }
}
