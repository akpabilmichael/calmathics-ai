<?php

namespace App\Policies\Peer;

use App\Models\Peer\LearningGoal;
use App\Models\User;

class LearningGoalPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, LearningGoal $goal): bool
    {
        return $user->id === $goal->user_id;
    }

    public function update(User $user, LearningGoal $goal): bool
    {
        return $user->id === $goal->user_id;
    }

    public function delete(User $user, LearningGoal $goal): bool
    {
        return $user->id === $goal->user_id;
    }
}
