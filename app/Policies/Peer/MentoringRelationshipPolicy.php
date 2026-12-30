<?php

namespace App\Policies\Peer;

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Models\Peer\MentoringRelationship;
use App\Models\User;

class MentoringRelationshipPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, MentoringRelationship $relationship): bool
    {
        return $relationship->isParticipant($user);
    }

    public function schedule(User $user, MentoringRelationship $relationship): bool
    {
        return $relationship->isParticipant($user)
            && $relationship->status === MentoringRelationshipStatus::Active;
    }

    public function end(User $user, MentoringRelationship $relationship): bool
    {
        return $relationship->isParticipant($user);
    }
}
