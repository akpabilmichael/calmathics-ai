<?php

namespace App\Services\Peer;

use App\Enums\Peer\GoalStatus;
use App\Enums\Peer\GoalTargetType;
use App\Enums\Peer\ProgressEventType;
use App\Models\Peer\Answer;
use App\Models\Peer\LearningGoal;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\ProgressEvent;
use App\Models\Peer\Question;
use App\Models\Peer\StudyGroupPost;
use App\Models\User;
use App\Notifications\Peer\GoalAchieved;
use Illuminate\Support\Facades\DB;

class LearningGoalService
{
    public function create(PeerProfile $profile, array $data): LearningGoal
    {
        return LearningGoal::create([
            'user_id' => $profile->user_id,
            'curriculum_subject_id' => $data['subject_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'target_type' => $data['target_type'] ?? GoalTargetType::Custom->value,
            'target_value' => max(1, (int) $data['target_value']),
            'current_value' => $data['target_type'] === GoalTargetType::Custom->value
                ? max(0, (int) ($data['current_value'] ?? 0))
                : 0,
            'status' => GoalStatus::Active,
            'due_date' => $data['due_date'] ?? null,
        ])->load('subject');
    }

    public function update(LearningGoal $goal, array $data): LearningGoal
    {
        $goal->update([
            'curriculum_subject_id' => $data['subject_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'target_type' => $data['target_type'] ?? $goal->target_type->value,
            'target_value' => max(1, (int) $data['target_value']),
            'current_value' => ($data['target_type'] ?? $goal->target_type->value) === GoalTargetType::Custom->value
                ? max(0, (int) ($data['current_value'] ?? $goal->current_value))
                : $goal->current_value,
            'due_date' => $data['due_date'] ?? null,
        ]);

        return $goal->fresh(['subject']);
    }

    public function archive(LearningGoal $goal): void
    {
        $goal->update(['status' => GoalStatus::Archived]);
    }

    public function refreshForUser(User $user): void
    {
        $profile = $user->peerProfile;

        if (! $profile) {
            return;
        }

        $goals = LearningGoal::query()
            ->where('user_id', $user->id)
            ->where('status', GoalStatus::Active->value)
            ->get();

        foreach ($goals as $goal) {
            $current = $this->currentValue($goal, $user);

            $attributes = ['current_value' => $current];

            if ($current >= $goal->target_value) {
                $attributes['status'] = GoalStatus::Achieved;
            }

            $goal->update($attributes);

            if ($attributes['status'] ?? null) {
                $alreadyRecorded = ProgressEvent::query()
                    ->where('user_id', $user->id)
                    ->where('type', ProgressEventType::GoalAchieved->value)
                    ->where('source_type', $goal->getMorphClass())
                    ->where('source_id', $goal->id)
                    ->exists();

                if (! $alreadyRecorded) {
                    DB::transaction(function () use ($user, $goal) {
                        ProgressEvent::create([
                            'user_id' => $user->id,
                            'type' => ProgressEventType::GoalAchieved,
                            'curriculum_subject_id' => $goal->curriculum_subject_id,
                            'source_type' => $goal->getMorphClass(),
                            'source_id' => $goal->id,
                            'metadata' => ['title' => $goal->title],
                            'occurred_at' => now(),
                        ]);
                    });

                    $user->notify(new GoalAchieved($goal));
                }
            }
        }
    }

    protected function currentValue(LearningGoal $goal, User $user): int
    {
        $since = $goal->created_at ?? now()->subYear();

        return match ($goal->target_type) {
            GoalTargetType::Sessions => MentoringSession::query()
                ->where('status', 'completed')
                ->where('completed_at', '>=', $since)
                ->where(function ($query) use ($user) {
                    $query->where('mentor_id', $user->id)
                        ->orWhereHas('participants', fn ($query) => $query->where('user_id', $user->id));
                })
                ->count(),
            GoalTargetType::AcceptedAnswers => Answer::query()
                ->where('user_id', $user->id)
                ->where('is_accepted', true)
                ->where('created_at', '>=', $since)
                ->count(),
            GoalTargetType::QuestionsAsked => Question::query()
                ->where('user_id', $user->id)
                ->where('created_at', '>=', $since)
                ->count(),
            GoalTargetType::GroupPosts => StudyGroupPost::query()
                ->where('author_id', $user->id)
                ->where('status', 'visible')
                ->where('created_at', '>=', $since)
                ->count(),
            GoalTargetType::Custom => $goal->current_value,
        };
    }
}
