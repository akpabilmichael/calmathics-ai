<?php

namespace App\Services\Peer;

use App\Enums\Peer\ProgressEventType;
use App\Models\Peer\PointRule;
use App\Models\Peer\PointTransaction;
use App\Models\Peer\ProgressEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RewardService
{
    public function award(
        User $user,
        string $ruleKey,
        ?Model $source = null,
        ?string $reason = null,
        ?User $awardedBy = null,
        ?ProgressEventType $eventType = null
    ): ?PointTransaction {
        $rule = PointRule::query()->active()->where('key', $ruleKey)->first();

        if (! $rule) {
            return null;
        }

        $referenceKey = $source
            ? $source->getMorphClass().':'.$source->getKey()
            : 'manual';

        $idempotencyKey = hash(
            'sha256',
            implode('|', [$ruleKey, $user->id, $referenceKey, $reason ?? ''])
        );

        if (PointTransaction::query()->where('idempotency_key', $idempotencyKey)->exists()) {
            return null;
        }

        if ($rule->daily_cap !== null) {
            $earnedToday = PointTransaction::query()
                ->where('user_id', $user->id)
                ->where('rule_id', $rule->id)
                ->whereDate('created_at', today())
                ->sum('points');

            if ($earnedToday >= $rule->daily_cap) {
                return null;
            }
        }

        $transaction = DB::transaction(function () use ($user, $rule, $ruleKey, $source, $reason, $awardedBy, $idempotencyKey, $eventType) {
            $transaction = PointTransaction::create([
                'user_id' => $user->id,
                'rule_id' => $rule->id,
                'points' => $rule->points,
                'reason' => $reason ?? $rule->label,
                'reference_type' => $source?->getMorphClass(),
                'reference_id' => $source?->getKey(),
                'awarded_by' => $awardedBy?->id,
                'idempotency_key' => $idempotencyKey,
            ]);

            $profile = $user->peerProfile;

            if ($profile) {
                $profile->increment('points_balance', $rule->points);
            }

            ProgressEvent::create([
                'user_id' => $user->id,
                'type' => $eventType ?? $this->eventTypeForRule($ruleKey),
                'source_type' => $source?->getMorphClass(),
                'source_id' => $source?->getKey(),
                'points' => $rule->points,
                'metadata' => ['rule' => $rule->key, 'label' => $rule->label],
                'occurred_at' => now(),
            ]);

            return $transaction;
        });

        app(BadgeService::class)->evaluate($user);

        return $transaction;
    }

    public function adjust(User $user, int $points, string $reason, User $admin): PointTransaction
    {
        $transaction = DB::transaction(function () use ($user, $points, $reason, $admin) {
            $transaction = PointTransaction::create([
                'user_id' => $user->id,
                'rule_id' => null,
                'points' => $points,
                'reason' => $reason,
                'awarded_by' => $admin->id,
                'idempotency_key' => hash('sha256', 'manual|'.$user->id.'|'.Str::uuid()),
            ]);

            $user->peerProfile?->increment('points_balance', $points);

            return $transaction;
        });

        app(BadgeService::class)->evaluate($user);

        return $transaction;
    }

    public function pointsToday(User $user, PointRule $rule): int
    {
        return (int) PointTransaction::query()
            ->where('user_id', $user->id)
            ->where('rule_id', $rule->id)
            ->whereDate('created_at', today())
            ->sum('points');
    }

    protected function eventTypeForRule(string $ruleKey): ProgressEventType
    {
        return match ($ruleKey) {
            'session_completed_mentor', 'session_completed_mentee' => ProgressEventType::SessionCompleted,
            'feedback_given' => ProgressEventType::FeedbackGiven,
            'accepted_answer' => ProgressEventType::AcceptedAnswer,
            'helpful_answer' => ProgressEventType::HelpfulAnswer,
            default => ProgressEventType::PointsAwarded,
        };
    }
}
