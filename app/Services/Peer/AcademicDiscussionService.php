<?php

namespace App\Services\Peer;

use App\Enums\Peer\ContentStatus;
use App\Enums\Peer\DiscussionType;
use App\Enums\Peer\QuestionStatus;
use App\Models\Peer\Answer;
use App\Models\Peer\AnswerVote;
use App\Models\Peer\Comment;
use App\Models\Peer\Question;
use App\Models\Peer\StudyGroupPost;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AcademicDiscussionService
{
    public function createQuestion(User $user, array $data, ?UploadedFile $image = null): Question
    {
        $type = DiscussionType::from($data['type'] ?? DiscussionType::Question->value);
        $body = trim((string) ($data['body'] ?? ''));
        $title = $body !== ''
            ? Str::limit(preg_replace('/\s+/', ' ', $body) ?? $body, 120)
            : Str::limit($type->label().' shared by '.$user->name, 120);

        $question = Question::create([
            'user_id' => $user->id,
            'curriculum_subject_id' => null,
            'curriculum_content_id' => null,
            'title' => $title,
            'type' => $type,
            'image_path' => $image?->store('peer/discussions', 'local'),
            'body' => $body,
            'status' => QuestionStatus::Open,
        ])->load(['user.peerProfile', 'subject', 'content']);

        if ($user->peerProfile) {
            app(LearningGoalService::class)->refreshForUser($user);
        }

        return $question;
    }

    public function answer(Question $question, User $user, string $body): Answer
    {
        if (! $question->isVisible() || $question->status === QuestionStatus::Closed) {
            throw ValidationException::withMessages([
                'answer' => 'This post is not open for new replies.',
            ]);
        }

        if ($question->user_id === $user->id) {
            throw ValidationException::withMessages([
                'answer' => 'You cannot reply to your own post.',
            ]);
        }

        $answer = DB::transaction(function () use ($question, $user, $body) {
            $answer = $question->answers()->create([
                'user_id' => $user->id,
                'body' => $body,
                'status' => ContentStatus::Visible,
            ]);

            $question->increment('answers_count');

            return $answer;
        });

        if ($user->peerProfile) {
            app(LearningGoalService::class)->refreshForUser($user);
        }

        return $answer->load('user.peerProfile');
    }

    /**
     * Add a comment to an answer or a study group post.
     */
    public function comment(Answer|StudyGroupPost $commentable, User $user, string $body): Comment
    {
        if ($commentable instanceof Answer) {
            if (! $commentable->isVisible() || ! $commentable->question?->isVisible()) {
                throw ValidationException::withMessages([
                    'comment' => 'This answer is not available for comments.',
                ]);
            }
        }

        if ($commentable instanceof StudyGroupPost) {
            if (! $commentable->isVisible()) {
                throw ValidationException::withMessages([
                    'comment' => 'This post is not available for comments.',
                ]);
            }

            if (! $commentable->group?->status->isActive() || ! $commentable->group->isMember($user)) {
                throw ValidationException::withMessages([
                    'comment' => 'Only active group members can comment on this post.',
                ]);
            }
        }

        return $commentable->comments()->create([
            'user_id' => $user->id,
            'body' => $body,
            'status' => ContentStatus::Visible,
        ])->load('user.peerProfile');
    }

    public function accept(Question $question, Answer $answer, User $asker): bool
    {
        if (! $question->isQuestion()) {
            throw ValidationException::withMessages([
                'answer' => 'Only questions can have an accepted answer.',
            ]);
        }

        if ($question->user_id !== $asker->id) {
            throw ValidationException::withMessages([
                'answer' => 'Only the student who asked the question can accept an answer.',
            ]);
        }

        if ((int) $answer->peer_question_id !== (int) $question->id) {
            throw ValidationException::withMessages([
                'answer' => 'That answer does not belong to this question.',
            ]);
        }

        $accepted = DB::transaction(function () use ($question, $answer) {
            $wasAccepted = $answer->is_accepted;

            $question->answers()->where('is_accepted', true)->update(['is_accepted' => false]);

            if ($wasAccepted) {
                $answer->update(['is_accepted' => false]);
                $question->update(['status' => QuestionStatus::Open]);

                return false;
            }

            $answer->update(['is_accepted' => true]);
            $question->update(['status' => QuestionStatus::Resolved]);

            return true;
        });

        if ($accepted && $answer->user?->peerProfile) {
            app(RewardService::class)->award(
                $answer->user,
                'accepted_answer',
                $answer,
                'Accepted answer on: '.$question->title
            );
            app(LearningGoalService::class)->refreshForUser($answer->user);
        }

        return $accepted;
    }

    /**
     * Rate an answer as agree (+1) or disagree (-1). Rating the same option
     * again removes the rating. Every registered CalMathics student can rate.
     */
    public function rate(Answer $answer, User $user, int $value): int
    {
        if (! $answer->isVisible() || ! $answer->question?->isVisible()) {
            throw ValidationException::withMessages([
                'answer' => 'This answer is not available.',
            ]);
        }

        if ($answer->user_id === $user->id) {
            throw ValidationException::withMessages([
                'answer' => 'You cannot rate your own answer.',
            ]);
        }

        $value = $value >= 0 ? 1 : -1;
        $award = false;

        DB::transaction(function () use ($answer, $user, $value, &$award) {
            $vote = AnswerVote::query()
                ->where('peer_answer_id', $answer->id)
                ->where('user_id', $user->id)
                ->first();

            if ($vote && $vote->value === $value) {
                $vote->delete();
            } elseif ($vote) {
                $award = $value === 1;
                $vote->update(['value' => $value]);
            } else {
                AnswerVote::create([
                    'peer_answer_id' => $answer->id,
                    'user_id' => $user->id,
                    'value' => $value,
                ]);

                $award = $value === 1;
            }

            $answer->update([
                'helpful_count' => $answer->votes()->where('value', 1)->count(),
                'disagree_count' => $answer->votes()->where('value', -1)->count(),
            ]);
        });

        $answer->refresh();

        if ($award && $answer->user?->peerProfile) {
            app(RewardService::class)->award(
                $answer->user,
                'helpful_answer',
                $answer,
                'Agreed answer in a public discussion'
            );
            app(LearningGoalService::class)->refreshForUser($answer->user);
        }

        return $answer->helpful_count - $answer->disagree_count;
    }

    /**
     * Backwards-compatible helper for older callers.
     */
    public function toggleHelpful(Answer $answer, User $user): bool
    {
        $before = (int) $answer->helpful_count;
        $this->rate($answer, $user, 1);

        return (int) $answer->fresh()->helpful_count > $before;
    }

    public function incrementViews(Question $question): void
    {
        $key = 'peer_question_viewed.'.$question->id;

        if (! session()->has($key)) {
            $question->increment('views_count');
            session()->put($key, true);
        }
    }

    public function close(Question $question, User $actor): void
    {
        if ($question->user_id !== $actor->id && $actor->role !== 'admin') {
            throw ValidationException::withMessages([
                'question' => 'Only the student who asked the question or CalMathics can close it.',
            ]);
        }

        $question->update(['status' => QuestionStatus::Closed]);
    }
}
