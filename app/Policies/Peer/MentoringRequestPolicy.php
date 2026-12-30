<?php

namespace App\Policies\Peer;

use App\Models\Peer\MentoringRequest;
use App\Models\User;

class MentoringRequestPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        return $user->role === 'admin' ? true : null;
    }

    public function view(User $user, MentoringRequest $request): bool
    {
        return $request->isParticipant($user);
    }

    public function accept(User $user, MentoringRequest $request): bool
    {
        return $user->id === $request->mentor_id;
    }

    public function decline(User $user, MentoringRequest $request): bool
    {
        return $user->id === $request->mentor_id;
    }

    public function cancel(User $user, MentoringRequest $request): bool
    {
        return $user->id === $request->mentee_id;
    }
}
