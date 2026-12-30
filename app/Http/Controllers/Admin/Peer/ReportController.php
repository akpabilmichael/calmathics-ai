<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Enums\Peer\ReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\ResolveReportRequest;
use App\Models\Peer\Answer;
use App\Models\Peer\Comment;
use App\Models\Peer\MentoringSession;
use App\Models\Peer\Report;
use App\Models\Peer\SessionMessage;
use App\Models\Peer\StudyGroupPost;
use App\Services\Peer\AuditService;
use App\Services\Peer\PeerReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = Report::query()
            ->with(['reporter', 'reportedUser'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        return view('admin.peer.reports.index', [
            'reports' => $query->paginate(20)->withQueryString(),
            'openCount' => Report::query()->open()->count(),
        ]);
    }

    public function show(Report $report, PeerReportService $reports): View
    {
        $report->load(['reporter', 'reportedUser', 'resolver', 'reportable']);

        if ($report->reportable instanceof MentoringSession) {
            $report->reportable->load(['mentor.peerProfile', 'subject', 'participants.user.peerProfile', 'messages.sender.peerProfile']);
        }

        if ($report->reportable instanceof SessionMessage) {
            $report->reportable->load(['session', 'sender.peerProfile']);
        }

        if ($report->reportable instanceof StudyGroupPost) {
            $report->reportable->load(['group', 'author.peerProfile']);
        }

        if ($report->reportable instanceof Answer) {
            $report->reportable->load(['question', 'user.peerProfile']);
        }

        if ($report->reportable instanceof Comment) {
            $report->reportable->load(['user.peerProfile', 'commentable']);

            if ($report->reportable->commentable instanceof StudyGroupPost) {
                $report->reportable->commentable->load('group');
            }

            if ($report->reportable->commentable instanceof Answer) {
                $report->reportable->commentable->load('question');
            }
        }

        $reports->markReviewing($report, request()->user());

        return view('admin.peer.reports.show', [
            'report' => $report->fresh(['reporter', 'reportedUser', 'resolver', 'reportable']),
            'statuses' => ReportStatus::cases(),
        ]);
    }

    public function resolve(
        ResolveReportRequest $request,
        Report $report,
        PeerReportService $reports,
        AuditService $audit
    ): RedirectResponse {
        $data = $request->validated();

        $reports->resolve($report, $request->user(), $data['decision'], $data['notes'] ?? null);

        $audit->log(
            'report.'.$data['decision'],
            $report,
            'Peer Learning report '.$data['decision'],
            [],
            ['notes' => $data['notes'] ?? null]
        );

        return redirect()
            ->route('admin.peer.reports.index')
            ->with('status', 'Report '.$data['decision'].'.');
    }
}
