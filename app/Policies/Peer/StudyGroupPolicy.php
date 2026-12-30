<?php

namespace App\Policies\Peer;

use App\Enums\Peer\GroupStatus;
use App\Enums\Peer\GroupVisibility;
use App\Models\Peer\StudyGroup;
use App\Models\User;

class StudyGroupPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, StudyGroup $group): bool
    {
        return $group->isMember($user)
            || ($group->status === GroupStatus::Active && $group->visibility === GroupVisibility::Public);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function join(User $user, StudyGroup $group): bool
    {
        return $group->status === GroupStatus::Active;
    }

    public function leave(User $user, StudyGroup $group): bool
    {
        return $group->isMember($user) && ! $group->isOwner($user);
    }

    public function post(User $user, StudyGroup $group): bool
    {
        return $group->status === GroupStatus::Active && $group->isMember($user);
    }

    public function moderate(User $user, StudyGroup $group): bool
    {
        return $group->canModerate($user);
    }

    public function invite(User $user, StudyGroup $group): bool
    {
        return $group->canModerate($user);
    }

    public function archive(User $user, StudyGroup $group): bool
    {
        return $group->isOwner($user);
    }
}
