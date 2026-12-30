<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Enums\Peer\MentorStatus;
use App\Http\Controllers\Controller;
use App\Models\Peer\MentoringRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MentorMenteesController extends Controller
{
    public function index(Request $request): View
    {
        $profile = $request->user()->peerProfile()->firstOrFail();

        $relationships = $profile->mentoringRelationshipsAsMentor()
            ->with(['mentee.peerProfile', 'subject'])
            ->withCount('sessions')
            ->where('status', MentoringRelationshipStatus::Active->value)
            ->latest('started_at')
            ->get();

        $pendingRequests = MentoringRequest::query()
            ->where('mentor_id', $profile->user_id)
            ->pending()
            ->with(['mentee.peerProfile', 'subject'])
            ->latest()
            ->get();

        return view('peer.mentor.mentees', [
            'profile' => $profile,
            'relationships' => $relationships,
            'pendingRequests' => $pendingRequests,
        ]);
    }

    public function toggleAccepting(Request $request): RedirectResponse
    {
        $profile = $request->user()->peerProfile()->firstOrFail();

        abort_unless($profile->mentor_status === MentorStatus::Approved, 403);

        $profile->update([
            'is_accepting_requests' => ! $profile->is_accepting_requests,
        ]);

        return back()->with('status', $profile->is_accepting_requests
            ? 'You are now accepting new mentoring requests.'
            : 'New mentoring requests are paused. You can turn them back on at any time.');
    }
}
