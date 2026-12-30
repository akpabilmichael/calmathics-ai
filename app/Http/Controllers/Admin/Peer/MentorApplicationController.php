<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\ReviewMentorApplicationSubjectRequest;
use App\Models\Peer\MentorApplication;
use App\Models\Peer\MentorApplicationSubject;
use App\Services\Peer\AuditService;
use App\Services\Peer\MentorApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MentorApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $query = MentorApplication::query()
            ->with(['user', 'profile.school', 'profile.region', 'subjects.subject'])
            ->latest();

        $status = $request->string('status')->toString();

        if (in_array($status, ['submitted', 'under_review', 'assessment', 'approved', 'rejected', 'withdrawn'], true)) {
            $query->where('status', $status);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->whereHas('user', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return view('admin.peer.applications.index', [
            'applications' => $query->paginate(20)->withQueryString(),
            'pendingCount' => MentorApplication::query()->open()->count(),
        ]);
    }

    public function show(MentorApplication $application): View
    {
        $application->load([
            'user',
            'profile.school.region',
            'profile.region',
            'profile.programme',
            'profile.mentorSubjects.subject',
            'subjects.subject',
            'reviewer',
        ]);

        return view('admin.peer.applications.show', [
            'application' => $application,
        ]);
    }

    public function reviewSubject(
        ReviewMentorApplicationSubjectRequest $request,
        MentorApplication $application,
        MentorApplicationSubject $applicationSubject,
        MentorApplicationService $applications,
        AuditService $audit
    ): RedirectResponse {
        abort_unless((int) $applicationSubject->peer_mentor_application_id === (int) $application->id, 404);

        $data = $request->validated();

        if ($data['decision'] === 'approved') {
            $applications->approveSubject($application, $applicationSubject, $request->user(), $data);
        } else {
            $applications->rejectSubject($application, $applicationSubject, $request->user(), $data);
        }

        $audit->log(
            'mentor_application.subject_'.$data['decision'],
            $applicationSubject,
            'Mentor application subject '.$data['decision'].' for application #'.$application->id,
            [],
            ['status' => $data['decision'], 'score' => $data['score'] ?? null]
        );

        return back()->with('status', 'Subject decision recorded.');
    }
}
