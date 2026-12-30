<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Enums\Peer\QuestionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\ModerateQuestionRequest;
use App\Models\Peer\Answer;
use App\Models\Peer\Comment;
use App\Models\Peer\Question;
use App\Services\Peer\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuestionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Question::query()
            ->with(['user.peerProfile', 'subject'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('subject_id')) {
            $query->where('curriculum_subject_id', $request->integer('subject_id'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('title', 'like', "%{$search}%");
        }

        return view('admin.peer.questions.index', [
            'questions' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function show(Question $question): View
    {
        $question->load([
            'user.peerProfile',
            'subject',
            'answers' => fn ($query) => $query->with([
                'user.peerProfile',
                'comments' => fn ($query) => $query->with('user.peerProfile')->oldest(),
            ])->orderByDesc('is_accepted')->oldest(),
        ]);

        return view('admin.peer.questions.show', [
            'question' => $question,
        ]);
    }

    public function moderate(
        ModerateQuestionRequest $request,
        Question $question,
        AuditService $audit
    ): RedirectResponse {
        $data = $request->validated();

        $status = match ($data['decision']) {
            'hide' => QuestionStatus::Hidden,
            'close' => QuestionStatus::Closed,
            default => QuestionStatus::Open,
        };

        $before = ['status' => $question->status->value];
        $question->update(['status' => $status]);

        $audit->log(
            'question.'.$data['decision'],
            $question,
            'Question moderated: '.$data['decision'].($data['reason'] ? ' — '.$data['reason'] : ''),
            $before,
            ['status' => $status->value]
        );

        return back()->with('status', 'Question updated.');
    }

    public function moderateAnswer(
        Request $request,
        Question $question,
        Answer $answer,
        AuditService $audit
    ): RedirectResponse {
        abort_unless((int) $answer->peer_question_id === (int) $question->id, 404);

        $data = $request->validate([
            'action' => ['required', Rule::in(['hide', 'show'])],
        ]);

        $before = ['status' => $answer->status->value];
        $answer->update(['status' => $data['action'] === 'hide' ? 'hidden' : 'visible']);

        $audit->log(
            'answer.'.$data['action'],
            $answer,
            'Answer moderated: '.$data['action'],
            $before,
            ['status' => $answer->fresh()->status->value]
        );

        return back()->with('status', 'Answer updated.');
    }

    public function moderateComment(Request $request, Comment $comment, AuditService $audit): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['hide', 'show'])],
        ]);

        $before = ['status' => $comment->status->value];
        $comment->update(['status' => $data['action'] === 'hide' ? 'hidden' : 'visible']);

        $audit->log(
            'comment.'.$data['action'],
            $comment,
            'Comment moderated: '.$data['action'],
            $before,
            ['status' => $comment->fresh()->status->value]
        );

        return back()->with('status', 'Comment updated.');
    }
}
