<?php

namespace App\Policies\Peer;

use App\Models\Peer\MentorApplication;
use App\Models\User;

class MentorApplicationPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, MentorApplication $application): bool
    {
        return $user->id === $application->user_id;
    }

    public function update(User $user, MentorApplication $application): bool
    {
        return $user->id === $application->user_id;
    }
}
