<?php

namespace App\Services\Peer;

use App\Enums\Peer\BadgeCriteria;
use App\Enums\Peer\ProgressEventType;
use App\Models\Peer\Answer;
use App\Models\Peer\Badge;
use App\Models\Peer\BadgeAward;
use App\Models\Peer\ProgressEvent;
use App\Models\Peer\StudyGroupPost;
use App\Models\User;
use App\Notifications\Peer\BadgeAwarded;
use Illuminate\Support\Facades\DB;

class BadgeService
{
    /**
     * Evaluate all active badges for a student and award newly qualified ones.
     *
     * @return array<int, Badge>
     */
    public function evaluate(User $user): array
    {
        $profile = $user->peerProfile;

        if (! $profile) {
            return [];
        }

        $awardedIds = $user->peerBadgeAwards()->pluck('badge_id')->all();
        $newBadges = [];

        $badges = Badge::query()
            ->active()
            ->whereNotIn('id', $awardedIds)
            ->ordered()
            ->get();

        foreach ($badges as $badge) {
            if (! $this->matches($user, $badge)) {
                continue;
            }

            $award = DB::transaction(function () use ($user, $badge) {
                $award = BadgeAward::firstOrCreate(
                    ['badge_id' => $badge->id, 'user_id' => $user->id],
                    [
                        'evidence' => [
                            'criteria_type' => $badge->criteria_type->value,
                            'criteria_value' => $badge->criteria_value,
                            'evaluated_at' => now()->toIso8601String(),
                        ],
                        'awarded_at' => now(),
                    ]
                );

                if ($award->wasRecentlyCreated) {
                    ProgressEvent::create([
                        'user_id' => $user->id,
                        'type' => ProgressEventType::BadgeAwarded,
                        'source_type' => $badge->getMorphClass(),
                        'source_id' => $badge->id,
                        'metadata' => ['badge' => $badge->key, 'name' => $badge->name],
                        'occurred_at' => now(),
                    ]);
                }

                return $award;
            });

            if ($award->wasRecentlyCreated) {
                $newBadges[] = $badge;
                $user->notify(new BadgeAwarded($badge));
            }
        }

        return $newBadges;
    }

    public function manualAward(Badge $badge, User $user, User $admin): BadgeAward
    {
        $award = BadgeAward::firstOrCreate(
            ['badge_id' => $badge->id, 'user_id' => $user->id],
            [
                'awarded_by' => $admin->id,
                'evidence' => ['manual' => true, 'awarded_by' => $admin->id],
                'awarded_at' => now(),
            ]
        );

        if ($award->wasRecentlyCreated) {
            $user->notify(new BadgeAwarded($badge));
        }

        return $award;
    }

    protected function matches(User $user, Badge $badge): bool
    {
        $profile = $user->peerProfile;

        if (! $profile) {
            return false;
        }

        return match ($badge->criteria_type) {
            BadgeCriteria::SessionsCompleted => $profile->sessions_completed >= $badge->criteria_value,
            BadgeCriteria::AcceptedAnswers => Answer::query()
                ->where('user_id', $user->id)
                ->where('is_accepted', true)
                ->count() >= $badge->criteria_value,
            BadgeCriteria::HelpfulAnswers => Answer::query()
                ->where('user_id', $user->id)
                ->sum('helpful_count') >= $badge->criteria_value,
            BadgeCriteria::Rating => $profile->rating_count >= 3
                && ((float) $profile->rating_avg * 10) >= $badge->criteria_value,
            BadgeCriteria::GroupPosts => StudyGroupPost::query()
                ->where('author_id', $user->id)
                ->where('status', 'visible')
                ->count() >= $badge->criteria_value,
            BadgeCriteria::Points => $profile->points_balance >= $badge->criteria_value,
        };
    }
}
