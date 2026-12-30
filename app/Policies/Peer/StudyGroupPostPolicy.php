<?php

namespace App\Policies\Peer;

use App\Models\Peer\StudyGroupPost;
use App\Models\User;

class StudyGroupPostPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, StudyGroupPost $post): bool
    {
        return $post->group?->isMember($user) ?? false;
    }

    public function moderate(User $user, StudyGroupPost $post): bool
    {
        return $post->group?->canModerate($user) ?? false;
    }
}
