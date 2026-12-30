<?php

namespace App\Policies\Peer;

use App\Models\Peer\Question;
use App\Models\User;

class QuestionPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, Question $question): bool
    {
        return $question->isVisible();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Question $question): bool
    {
        return $question->user_id === $user->id;
    }

    public function close(User $user, Question $question): bool
    {
        return $question->user_id === $user->id;
    }

    public function accept(User $user, Question $question): bool
    {
        return $question->user_id === $user->id;
    }
}
