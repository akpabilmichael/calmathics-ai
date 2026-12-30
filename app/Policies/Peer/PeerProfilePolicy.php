<?php

namespace App\Policies\Peer;

use App\Models\Peer\PeerProfile;
use App\Models\User;

class PeerProfilePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, PeerProfile $profile): bool
    {
        return $user->id === $profile->user_id;
    }

    public function update(User $user, PeerProfile $profile): bool
    {
        return $user->id === $profile->user_id;
    }
}
