<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePeerEnrolled
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->peerProfile;

        if (! $profile || ! $profile->hasCompletedOnboarding()) {
            return redirect()
                ->route('peer.join')
                ->with('info', 'Complete your Peer Learning profile to continue.');
        }

        return $next($request);
    }
}
