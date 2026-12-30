<?php

namespace App\Http\Controllers\Peer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreCommentRequest;
use App\Models\Peer\Answer;
use App\Models\Peer\Comment;
use App\Models\Peer\StudyGroupPost;
use App\Services\Peer\AcademicDiscussionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, AcademicDiscussionService $discussion): RedirectResponse
    {
        Gate::authorize('create', Comment::class);

        $data = $request->validated();

        $commentable = match ($data['commentable_type']) {
            'answer' => Answer::query()->findOrFail($data['commentable_id']),
            'group_post' => StudyGroupPost::query()->findOrFail($data['commentable_id']),
        };

        $discussion->comment($commentable, $request->user(), $data['body']);

        return back()->with('status', 'Comment added.');
    }
}
