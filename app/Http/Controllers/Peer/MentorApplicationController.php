<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\MentorApplicationSubjectStatus;
use App\Enums\Peer\MentorStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreMentorApplicationRequest;
use App\Http\Requests\Peer\SubmitMentorAssessmentRequest;
use App\Models\CurriculumSubject;
use App\Models\GameQuestion;
use App\Models\Peer\MentorApplication;
use App\Models\Peer\MentorApplicationSubject;
use App\Services\Peer\MentorApplicationService;
use App\Services\Peer\MentorAssessmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MentorApplicationController extends Controller
{
    public function apply(Request $request, MentorApplicationService $applications): View|RedirectResponse
    {
        $profile = $request->user()->peerProfile()->firstOrFail();

        if ($profile->mentor_status === MentorStatus::Approved) {
            return $applications->applicationFor($request->user())
                ? redirect()->route('peer.mentor.application')->with('info', 'You are already an approved mentor.')
                : redirect()->route('peer.mentor.mentees')->with('info', 'You are already an approved mentor.');
        }

        $application = $applications->applicationFor($request->user());

        if ($application && $application->status->isOpen()) {
            return redirect()->route('peer.mentor.application')->with('info', 'Your application is already under review.');
        }

        return view('peer.mentor.apply', [
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
            'application' => $application,
        ]);
    }

    public function store(
        StoreMentorApplicationRequest $request,
        MentorApplicationService $applications
    ): RedirectResponse {
        $profile = $request->user()->peerProfile()->firstOrFail();

        $applications->submit($request->user(), $profile, $request->validated());

        return redirect()
            ->route('peer.mentor.application')
            ->with('status', 'Your mentor application was submitted. CalMathics will review your subjects and assessment.');
    }

    public function show(
        Request $request,
        MentorApplicationService $applications,
        MentorAssessmentService $assessment
    ): View|RedirectResponse {
        $application = $applications->applicationFor($request->user());

        if (! $application) {
            return $request->user()->peerProfile?->mentor_status === MentorStatus::Approved
                ? redirect()->route('peer.mentor.mentees')->with('info', 'You are an approved mentor.')
                : redirect()->route('peer.mentor.apply');
        }

        $autoAssessable = [];

        foreach ($application->subjects as $subject) {
            if ($subject->subject) {
                $autoAssessable[$subject->id] = $assessment->canAutoAssess($subject->subject);
            }
        }

        return view('peer.mentor.application', [
            'application' => $application,
            'autoAssessable' => $autoAssessable,
            'profile' => $request->user()->peerProfile,
        ]);
    }

    public function withdraw(MentorApplication $application, MentorApplicationService $applications): RedirectResponse
    {
        Gate::authorize('update', $application);

        $applications->withdraw($application, $application->profile);

        return redirect()
            ->route('peer.mentor.application')
            ->with('status', 'Your mentor application was withdrawn.');
    }

    public function assessmentShow(
        MentorApplicationSubject $applicationSubject,
        MentorAssessmentService $assessment
    ): View|RedirectResponse {
        $applicationSubject->load(['application', 'subject']);

        abort_unless(
            $applicationSubject->application?->user_id === auth()->id(),
            403
        );

        if (! in_array($applicationSubject->status, [
            MentorApplicationSubjectStatus::Requested,
            MentorApplicationSubjectStatus::AssessmentPending,
        ], true)) {
            return back()->with('error', 'This subject assessment is already complete or closed.');
        }

        $questions = $assessment->questionsFor($applicationSubject->subject);

        if ($questions->count() < MentorAssessmentService::MINIMUM_QUESTIONS) {
            return back()->with('error', 'This subject needs a manual assessment by CalMathics. You do not need to do anything else.');
        }

        session()->put('peer_assessment.'.$applicationSubject->id, [
            'question_ids' => $questions->pluck('id')->all(),
            'started_at' => now()->timestamp,
        ]);

        return view('peer.mentor.assessment', [
            'applicationSubject' => $applicationSubject,
            'questions' => $questions,
        ]);
    }

    public function assessmentStore(
        SubmitMentorAssessmentRequest $request,
        MentorApplicationSubject $applicationSubject,
        MentorAssessmentService $assessment,
        MentorApplicationService $applications
    ): RedirectResponse {
        $applicationSubject->load(['application', 'subject']);

        abort_unless(
            $applicationSubject->application?->user_id === auth()->id(),
            403
        );

        $payload = session('peer_assessment.'.$applicationSubject->id);

        if (! $payload || (now()->timestamp - (int) $payload['started_at']) > 1800) {
            session()->forget('peer_assessment.'.$applicationSubject->id);

            return back()->with('error', 'The assessment session expired. Start the subject assessment again.');
        }

        $questions = GameQuestion::query()
            ->whereIn('id', $payload['question_ids'])
            ->get();

        $result = $assessment->score($questions, $request->input('answers', []));
        $passed = $result['percent'] >= 70;

        $applications->recordAutoAssessment($applicationSubject, $result['percent'], $passed);
        session()->forget('peer_assessment.'.$applicationSubject->id);

        return redirect()
            ->route('peer.mentor.application')
            ->with('status', 'Assessment submitted: '.$result['correct'].'/'.$result['total'].' correct ('.$result['percent'].'%). CalMathics will review the result.');
    }
}
