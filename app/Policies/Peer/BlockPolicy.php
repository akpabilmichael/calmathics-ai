<?php

namespace App\Policies\Peer;

use App\Models\Peer\Block;
use App\Models\User;

class BlockPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function delete(User $user, Block $block): bool
    {
        return $user->id === $block->blocker_id;
    }
}
