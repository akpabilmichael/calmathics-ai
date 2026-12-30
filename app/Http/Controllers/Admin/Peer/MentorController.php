<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\SessionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\UpdateMentorStatusRequest;
use App\Models\Peer\PeerProfile;
use App\Services\Peer\AuditService;
use App\Services\Peer\MentorApplicationService;
use App\Services\Peer\MentoringSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MentorController extends Controller
{
    public function index(Request $request): View
    {
        $query = PeerProfile::query()
            ->whereIn('mentor_status', [
                MentorStatus::Approved->value,
                MentorStatus::Suspended->value,
                MentorStatus::Revoked->value,
            ])
            ->with(['user', 'school', 'region', 'mentorSubjects.subject'])
            ->withCount([
                'mentoringRelationshipsAsMentor as active_mentees_count' => fn ($query) => $query->where('status', MentoringRelationshipStatus::Active->value),
                'mentoringSessionsAsMentor as completed_sessions_count' => fn ($query) => $query->where('status', SessionStatus::Completed->value),
            ])
            ->latest('approved_at');

        if ($request->filled('status')) {
            $query->where('mentor_status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($query) use ($search) {
                $query->where('display_name', 'like', "%{$search}%")
                    ->orWhere('handle', 'like', "%{$search}%")
                    ->orWhereHas('school', fn ($query) => $query->where('name', 'like', "%{$search}%"));
            });
        }

        return view('admin.peer.mentors.index', [
            'mentors' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function updateStatus(
        UpdateMentorStatusRequest $request,
        PeerProfile $profile,
        MentorApplicationService $applications,
        MentoringSessionService $sessions,
        AuditService $audit
    ): RedirectResponse {
        abort_unless(in_array($profile->mentor_status, [
            MentorStatus::Approved,
            MentorStatus::Suspended,
            MentorStatus::Revoked,
        ], true), 404);

        $data = $request->validated();

        $status = match ($data['decision']) {
            'suspend' => MentorStatus::Suspended,
            'revoke' => MentorStatus::Revoked,
            default => MentorStatus::Approved,
        };

        $before = ['mentor_status' => $profile->mentor_status?->value];

        $applications->changeMentorStatus($profile, $status, $request->user(), $data['reason']);

        if ($status !== MentorStatus::Approved) {
            $sessions->cancelFutureForMentor($profile->user, $data['reason']);
        }

        $audit->log(
            'mentor.status_'.$data['decision'],
            $profile,
            'Mentor status changed to '.$status->label().': '.$data['reason'],
            $before,
            ['mentor_status' => $status->value]
        );

        return back()->with('status', 'Mentor status updated.');
    }
}
