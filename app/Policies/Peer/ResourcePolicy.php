<?php

namespace App\Policies\Peer;

use App\Models\Peer\Resource;
use App\Models\User;

class ResourcePolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, Resource $resource): bool
    {
        return $resource->is_approved && $resource->is_active;
    }

    public function manage(User $user): bool
    {
        return $user->role === 'admin';
    }
}
