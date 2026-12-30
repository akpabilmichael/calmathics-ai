<?php

namespace App\Policies\Peer;

use App\Models\Peer\GuardianConsent;
use App\Models\User;

class GuardianConsentPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, GuardianConsent $consent): bool
    {
        return $user->id === $consent->user_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'student' || $user->role === 'teacher';
    }
}
