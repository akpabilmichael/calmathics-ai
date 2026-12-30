<?php

namespace App\Policies\Peer;

use App\Models\Peer\Answer;
use App\Models\User;

class AnswerPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, Answer $answer): bool
    {
        return $answer->isVisible() && ($answer->question?->isVisible() ?? false);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function rate(User $user, Answer $answer): bool
    {
        return $answer->user_id !== $user->id;
    }

    public function helpful(User $user, Answer $answer): bool
    {
        return $answer->user_id !== $user->id;
    }

    public function update(User $user, Answer $answer): bool
    {
        return $answer->user_id === $user->id;
    }
}
