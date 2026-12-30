<?php

namespace App\Policies\Peer;

use App\Models\Peer\SchoolRequest;
use App\Models\User;

class SchoolRequestPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, SchoolRequest $schoolRequest): bool
    {
        return $user->id === $schoolRequest->user_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'student' || $user->role === 'teacher';
    }
}
