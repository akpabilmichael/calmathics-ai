<?php

namespace App\Http\Controllers\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreMentoringSessionRequest;
use App\Http\Requests\Peer\StoreSessionFeedbackRequest;
use App\Http\Requests\Peer\StoreSessionMessageRequest;
use App\Models\Peer\MentoringRelationship;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\Resource;
use App\Services\Peer\MentoringSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function show(Request $request, MentoringSession $session): View
    {
        Gate::authorize('view', $session);

        $session->load([
            'mentor.peerProfile',
            'subject',
            'relationship',
            'participants.user.peerProfile',
            'feedback.author.peerProfile',
            'resourceLinks.resource.subject',
            'canceller',
        ]);

        $role = $session->participantRole($request->user());
        $messages = $session->messages()
            ->visible()
            ->with('sender.peerProfile')
            ->oldest()
            ->get();

        $counterpart = $session->counterpartFor($request->user())?->peerProfile;

        return view('peer.sessions.show', [
            'session' => $session,
            'role' => $role,
            'messages' => $messages,
            'counterpart' => $counterpart,
            'myFeedback' => $session->feedback->firstWhere('author_id', $request->user()->id),
            'availableResources' => Resource::query()->visible()->with('subject')->orderBy('title')->get(),
        ]);
    }

    public function attachResource(Request $request, MentoringSession $session): RedirectResponse
    {
        Gate::authorize('view', $session);

        $data = $request->validate([
            'resource_id' => [
                'required',
                'integer',
                Rule::exists('peer_resources', 'id')->where('is_approved', true)->where('is_active', true),
            ],
        ]);

        $session->resourceLinks()->firstOrCreate(
            ['peer_resource_id' => $data['resource_id']],
            ['added_by' => $request->user()->id]
        );

        return back()->with('status', 'Learning resource attached to the session.');
    }

    public function store(
        StoreMentoringSessionRequest $request,
        MentoringRelationship $relationship,
        MentoringSessionService $sessions
    ): RedirectResponse {
        Gate::authorize('schedule', $relationship);

        $session = $sessions->schedule($relationship, $request->user(), $request->validated());

        return redirect()
            ->route('peer.sessions.show', $session)
            ->with('status', 'Session scheduled. Both participants have been notified.');
    }

    public function message(
        StoreSessionMessageRequest $request,
        MentoringSession $session,
        MentoringSessionService $sessions
    ): RedirectResponse {
        Gate::authorize('postMessage', $session);

        $sessions->postMessage($session, $request->user(), $request->validated()['body']);

        return redirect()
            ->route('peer.sessions.show', $session)
            ->withFragment('messages')
            ->with('status', 'Message sent.');
    }

    public function complete(MentoringSession $session, MentoringSessionService $sessions): RedirectResponse
    {
        Gate::authorize('complete', $session);

        $sessions->markComplete($session, request()->user());

        return back()->with('status', 'Session marked complete. Your mentee has been asked to confirm.');
    }

    public function confirm(MentoringSession $session, MentoringSessionService $sessions): RedirectResponse
    {
        Gate::authorize('confirm', $session);

        $sessions->confirm($session, request()->user());

        return back()->with('status', 'Session confirmed as completed. Thank you.');
    }

    public function cancel(MentoringSession $session, MentoringSessionService $sessions): RedirectResponse
    {
        Gate::authorize('cancel', $session);

        $data = request()->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $sessions->cancel($session, request()->user(), $data['reason'] ?? null);

        return back()->with('status', 'Session cancelled.');
    }

    public function feedback(
        StoreSessionFeedbackRequest $request,
        MentoringSession $session,
        MentoringSessionService $sessions
    ): RedirectResponse {
        Gate::authorize('feedback', $session);

        $sessions->feedback($session, $request->user(), $request->validated());

        return back()->with('status', 'Thank you. Your feedback has been recorded.');
    }
}
