<?php

namespace App\Policies\Peer;

use App\Enums\Peer\SessionRole;
use App\Models\Peer\MentoringSession;
use App\Models\User;

class MentoringSessionPolicy
{
    public function view(User $user, MentoringSession $session): bool
    {
        return $user->role === 'admin' || $session->isParticipant($user);
    }

    public function viewMessages(User $user, MentoringSession $session): bool
    {
        return $user->role === 'admin' || $session->isParticipant($user);
    }

    public function postMessage(User $user, MentoringSession $session): bool
    {
        return $session->isParticipant($user);
    }

    public function complete(User $user, MentoringSession $session): bool
    {
        return $session->isMentor($user);
    }

    public function confirm(User $user, MentoringSession $session): bool
    {
        return $session->participants()
            ->where('user_id', $user->id)
            ->where('role', SessionRole::Mentee->value)
            ->exists();
    }

    public function cancel(User $user, MentoringSession $session): bool
    {
        return $session->isParticipant($user);
    }

    public function feedback(User $user, MentoringSession $session): bool
    {
        return $session->isParticipant($user);
    }
}
