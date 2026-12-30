<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Http\Controllers\Controller;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\SessionMessage;
use App\Services\Peer\AuditService;
use App\Services\Peer\PeerReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function index(Request $request): View
    {
        $query = MentoringSession::query()
            ->with(['mentor.peerProfile', 'subject', 'participants.user.peerProfile'])
            ->latest('scheduled_start_at');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('title', 'like', "%{$search}%");
        }

        return view('admin.peer.sessions.index', [
            'sessions' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function show(MentoringSession $session): View
    {
        $session->load([
            'mentor.peerProfile',
            'subject',
            'relationship',
            'participants.user.peerProfile',
            'messages.sender.peerProfile',
            'messages.hider',
            'feedback.author.peerProfile',
            'canceller',
        ]);

        return view('admin.peer.sessions.show', [
            'session' => $session,
        ]);
    }

    public function hideMessage(
        Request $request,
        MentoringSession $session,
        SessionMessage $message,
        PeerReportService $reports,
        AuditService $audit
    ): RedirectResponse {
        abort_unless((int) $message->session_id === (int) $session->id, 404);

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $reports->hideMessage($message, $request->user(), $data['reason']);

        $audit->log(
            'session.message_hidden',
            $message,
            'Moderator hid a session message: '.$data['reason']
        );

        return back()->with('status', 'Message hidden from participants.');
    }
}
