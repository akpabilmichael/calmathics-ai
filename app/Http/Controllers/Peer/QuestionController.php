<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\DiscussionType;
use App\Enums\Peer\QuestionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreAnswerRequest;
use App\Http\Requests\Peer\StoreQuestionRequest;
use App\Models\Peer\Answer;
use App\Models\Peer\Question;
use App\Services\Peer\AcademicDiscussionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuestionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Question::query()
            ->visible()
            ->with('user.peerProfile')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('body', 'like', "%{$search}%");
        }

        $activeType = DiscussionType::tryFrom((string) $request->query('type'));

        if ($activeType) {
            $query->where('type', $activeType->value);
        }

        return view('peer.questions.index', [
            'questions' => $query->paginate(12)->withQueryString(),
            'search' => $request->input('search'),
            'activeType' => $activeType,
        ]);
    }

    public function store(StoreQuestionRequest $request, AcademicDiscussionService $discussion): RedirectResponse
    {
        $question = $discussion->createQuestion(
            $request->user(),
            $request->validated(),
            $request->file('image')
        );

        return redirect()
            ->route('peer.questions.show', $question)
            ->with('status', $question->isQuestion() ? 'Your question was posted.' : 'Your post was published.');
    }

    public function image(Request $request, Question $question): StreamedResponse
    {
        Gate::authorize('view', $question);

        abort_unless(
            $question->image_path && Storage::disk('local')->exists($question->image_path),
            404
        );

        return Storage::disk('local')->response($question->image_path);
    }

    public function show(Request $request, Question $question, AcademicDiscussionService $discussion): View
    {
        Gate::authorize('view', $question);

        $discussion->incrementViews($question);

        $question->load(['user.peerProfile', 'subject']);

        $answers = $question->answers()
            ->visible()
            ->with([
                'user.peerProfile',
                'votes' => fn ($query) => $query->where('user_id', $request->user()->id),
                'comments' => fn ($query) => $query->visible()->with('user.peerProfile')->oldest(),
            ])
            ->orderByDesc('is_accepted')
            ->orderByDesc('helpful_count')
            ->oldest()
            ->get();

        return view('peer.questions.show', [
            'question' => $question,
            'answers' => $answers,
            'isOwner' => $question->user_id === $request->user()->id,
            'canAnswer' => $question->user_id !== $request->user()->id
                && ! in_array($question->status, [QuestionStatus::Closed, QuestionStatus::Hidden], true),
        ]);
    }

    public function answer(
        StoreAnswerRequest $request,
        Question $question,
        AcademicDiscussionService $discussion
    ): RedirectResponse {
        Gate::authorize('view', $question);

        $discussion->answer($question, $request->user(), $request->validated()['body']);

        return redirect()
            ->route('peer.questions.show', $question)
            ->withFragment('answers')
            ->with('status', 'Your answer was posted.');
    }

    public function accept(
        Request $request,
        Question $question,
        Answer $answer,
        AcademicDiscussionService $discussion
    ): RedirectResponse {
        Gate::authorize('accept', $question);

        if (! $question->isQuestion()) {
            return back()->with('error', 'Only questions can have an accepted answer.');
        }

        $accepted = $discussion->accept($question, $answer, $request->user());

        return redirect()
            ->route('peer.questions.show', $question)
            ->with('status', $accepted
                ? 'Answer accepted. The question is marked as resolved.'
                : 'Accepted answer removed.');
    }

    public function rate(
        Request $request,
        Answer $answer,
        AcademicDiscussionService $discussion
    ): RedirectResponse {
        Gate::authorize('rate', $answer);

        $data = $request->validate([
            'vote' => ['required', Rule::in(['agree', 'disagree'])],
        ]);

        $discussion->rate($answer, $request->user(), $data['vote'] === 'agree' ? 1 : -1);

        return back()->with('status', $data['vote'] === 'agree'
            ? 'You agreed with this answer.'
            : 'You disagreed with this answer.');
    }

    public function close(Request $request, Question $question, AcademicDiscussionService $discussion): RedirectResponse
    {
        Gate::authorize('close', $question);

        $data = $request->validate([
            'status' => ['required', Rule::in(['closed', 'open'])],
        ]);

        if ($data['status'] === 'closed') {
            $discussion->close($question, $request->user());
        } else {
            $question->update(['status' => QuestionStatus::Open]);
        }

        return back()->with('status', 'Post status updated.');
    }
}
