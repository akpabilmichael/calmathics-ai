<?php

namespace App\Http\Middleware;

use App\Enums\Peer\MentorStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePeerMentor
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->peerProfile;

        if (! $profile || $profile->mentor_status !== MentorStatus::Approved) {
            abort(403, 'This area is only available to approved mentors.');
        }

        return $next($request);
    }
}
