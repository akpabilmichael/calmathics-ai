<?php

namespace App\Http\Middleware;

use App\Enums\Peer\ParticipationStatus;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePeerActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $request->user()?->peerProfile;

        if (! $profile) {
            return redirect()->route('peer.join');
        }

        if ($profile->participation_status === ParticipationStatus::PendingConsent) {
            return redirect()
                ->route('peer.consent.show')
                ->with('info', 'A parent or guardian needs to give consent before you can take part.');
        }

        if (! $profile->participation_status->canParticipate()) {
            abort(403, 'Your Peer Learning access is currently restricted. Please contact CalMathics support.');
        }

        return $next($request);
    }
}
