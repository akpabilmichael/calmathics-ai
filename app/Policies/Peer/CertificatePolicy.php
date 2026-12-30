<?php

namespace App\Policies\Peer;

use App\Models\Peer\Certificate;
use App\Models\User;

class CertificatePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, Certificate $certificate): bool
    {
        return $user->id === $certificate->user_id;
    }
}
