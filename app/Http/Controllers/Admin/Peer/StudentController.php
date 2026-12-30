<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Enums\Peer\ParticipationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\AdjustPointsRequest;
use App\Http\Requests\Admin\Peer\UpdateStudentStatusRequest;
use App\Models\Peer\AuditLog;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\Report;
use App\Notifications\Peer\AccountRestricted;
use App\Services\Peer\AuditService;
use App\Services\Peer\MentoringSessionService;
use App\Services\Peer\RewardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = PeerProfile::query()
            ->with(['user', 'school', 'region'])
            ->withCount(['peerBadgeAwards', 'peerCertificates'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('participation_status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($query) use ($search) {
                $query->where('display_name', 'like', "%{$search}%")
                    ->orWhere('handle', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($query) => $query->where('name', 'like', "%{$search}%"));
            });
        }

        return view('admin.peer.students.index', [
            'profiles' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function show(PeerProfile $profile): View
    {
        $profile->load([
            'user',
            'school',
            'region',
            'programme',
            'mentorApplication.subjects.subject',
            'mentorSubjects.subject',
            'schoolVerifications',
            'peerBadgeAwards.badge',
            'peerCertificates',
            'peerLearningGoals.subject',
        ]);

        return view('admin.peer.students.show', [
            'profile' => $profile,
            'pointTransactions' => $profile->user->peerPointTransactions()->latest()->limit(20)->get(),
            'reportsAgainst' => Report::query()->where('reported_user_id', $profile->user_id)->latest()->limit(10)->get(),
            'auditLogs' => AuditLog::query()->where('auditable_type', $profile->getMorphClass())->where('auditable_id', $profile->id)->latest()->limit(10)->get(),
        ]);
    }

    public function updateStatus(
        UpdateStudentStatusRequest $request,
        PeerProfile $profile,
        MentoringSessionService $sessions,
        AuditService $audit
    ): RedirectResponse {
        $data = $request->validated();

        $status = match ($data['decision']) {
            'restrict' => ParticipationStatus::Restricted,
            'suspend' => ParticipationStatus::Suspended,
            default => ParticipationStatus::Active,
        };

        $before = ['participation_status' => $profile->participation_status?->value];

        $profile->update(['participation_status' => $status]);

        if ($status !== ParticipationStatus::Active) {
            $sessions->cancelFutureForUser($profile->user, $data['reason']);
        }

        $audit->log(
            'student.'.$data['decision'],
            $profile,
            'Student participation set to '.$status->label().': '.$data['reason'],
            $before,
            ['participation_status' => $status->value]
        );

        $profile->user?->notify(new AccountRestricted($status->label(), $data['reason']));

        return back()->with('status', 'Student status updated.');
    }

    public function adjustPoints(
        AdjustPointsRequest $request,
        PeerProfile $profile,
        RewardService $rewards,
        AuditService $audit
    ): RedirectResponse {
        $data = $request->validated();

        $rewards->adjust($profile->user, (int) $data['points'], $data['reason'], $request->user());

        $audit->log(
            'student.points_adjusted',
            $profile,
            'Adjusted points by '.$data['points'].': '.$data['reason']
        );

        return back()->with('status', 'Points adjusted.');
    }
}
