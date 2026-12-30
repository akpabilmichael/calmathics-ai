<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Http\Controllers\Controller;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\MentoringRequest;
use App\Services\Peer\MentoringRequestService;
use App\Services\Peer\MentoringSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MentoringController extends Controller
{
    public function index(Request $request, MentoringSessionService $sessions): View
    {
        $profile = $request->user()->peerProfile()->firstOrFail();

        $incoming = MentoringRequest::query()
            ->where('mentor_id', $profile->user_id)
            ->pending()
            ->with(['mentee.peerProfile', 'subject'])
            ->latest()
            ->get();

        $sent = MentoringRequest::query()
            ->where('mentee_id', $profile->user_id)
            ->with(['mentor.peerProfile', 'subject'])
            ->latest()
            ->limit(10)
            ->get();

        $mentorRelationships = $profile->mentoringRelationshipsAsMentor()
            ->with(['mentee.peerProfile', 'subject'])
            ->withCount('sessions')
            ->where('status', MentoringRelationshipStatus::Active->value)
            ->latest('started_at')
            ->get();

        $menteeRelationships = $profile->mentoringRelationshipsAsMentee()
            ->with(['mentor.peerProfile', 'subject'])
            ->withCount('sessions')
            ->where('status', MentoringRelationshipStatus::Active->value)
            ->latest('started_at')
            ->get();

        return view('peer.mentoring.index', [
            'profile' => $profile,
            'incoming' => $incoming,
            'sent' => $sent,
            'mentorRelationships' => $mentorRelationships,
            'menteeRelationships' => $menteeRelationships,
            'upcomingSessions' => $sessions->upcomingForProfile($profile),
            'recentSessions' => $sessions->recentForProfile($profile),
        ]);
    }

    public function accept(MentoringRequest $mentoringRequest, MentoringRequestService $requests): RedirectResponse
    {
        Gate::authorize('accept', $mentoringRequest);

        $requests->accept($mentoringRequest, request()->user());

        return back()->with('status', 'Request accepted. You can now schedule a session.');
    }

    public function decline(MentoringRequest $mentoringRequest, MentoringRequestService $requests): RedirectResponse
    {
        Gate::authorize('decline', $mentoringRequest);

        $data = request()->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $requests->decline($mentoringRequest, request()->user(), $data['reason'] ?? null);

        return back()->with('status', 'Request declined.');
    }

    public function cancel(MentoringRequest $mentoringRequest, MentoringRequestService $requests): RedirectResponse
    {
        Gate::authorize('cancel', $mentoringRequest);

        $requests->cancel($mentoringRequest, request()->user());

        return back()->with('status', 'Request cancelled.');
    }

    public function end(MentoringRelationship $relationship, MentoringSessionService $sessions): RedirectResponse
    {
        Gate::authorize('end', $relationship);

        foreach ($relationship->sessions()->whereIn('status', ['scheduled', 'awaiting_confirmation'])->get() as $session) {
            $sessions->cancel($session, request()->user(), 'The mentoring relationship was ended.');
        }

        $relationship->update([
            'status' => MentoringRelationshipStatus::Ended,
            'ended_at' => now(),
        ]);

        return back()->with('status', 'Mentoring relationship ended.');
    }
}
