<?php

namespace App\Policies\Peer;

use App\Models\Peer\SchoolVerification;
use App\Models\User;

class SchoolVerificationPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, SchoolVerification $verification): bool
    {
        return $user->id === $verification->user_id;
    }

    public function viewEvidence(User $user, SchoolVerification $verification): bool
    {
        return $user->id === $verification->user_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'student' || $user->role === 'teacher';
    }
}
