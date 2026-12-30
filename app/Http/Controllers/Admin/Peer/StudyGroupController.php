<?php

namespace App\Http\Controllers\Admin\Peer;

use App\Enums\Peer\GroupStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Peer\UpdateGroupStatusRequest;
use App\Models\Peer\StudyGroup;
use App\Models\Peer\StudyGroupPost;
use App\Services\Peer\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyGroupController extends Controller
{
    public function index(Request $request): View
    {
        $query = StudyGroup::query()
            ->with(['owner.peerProfile', 'subject'])
            ->withCount('activeMembers')
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('subject_id')) {
            $query->where('curriculum_subject_id', $request->integer('subject_id'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where('name', 'like', "%{$search}%");
        }

        return view('admin.peer.groups.index', [
            'groups' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function show(StudyGroup $group): View
    {
        $group->load([
            'owner.peerProfile',
            'subject',
            'school',
            'region',
            'activeMembers.user.peerProfile',
            'posts' => fn ($query) => $query->with([
                'author.peerProfile',
                'comments' => fn ($query) => $query->with('user.peerProfile')->oldest(),
            ])->orderByDesc('is_pinned')->latest(),
        ]);

        return view('admin.peer.groups.show', [
            'group' => $group,
        ]);
    }

    public function updateStatus(
        UpdateGroupStatusRequest $request,
        StudyGroup $group,
        AuditService $audit
    ): RedirectResponse {
        $data = $request->validated();

        $status = match ($data['decision']) {
            'archive' => GroupStatus::Archived,
            'suspend' => GroupStatus::Suspended,
            default => GroupStatus::Active,
        };

        $before = ['status' => $group->status->value];
        $group->update(['status' => $status]);

        $audit->log(
            'study_group.'.$data['decision'],
            $group,
            'Study group status changed to '.$status->label().($data['reason'] ? ': '.$data['reason'] : ''),
            $before,
            ['status' => $status->value]
        );

        return back()->with('status', 'Study group status updated.');
    }

    public function moderatePost(
        Request $request,
        StudyGroup $group,
        StudyGroupPost $post,
        AuditService $audit
    ): RedirectResponse {
        abort_unless((int) $post->peer_study_group_id === (int) $group->id, 404);

        $data = $request->validate([
            'action' => ['required', Rule::in(['pin', 'hide', 'show'])],
        ]);

        $before = ['status' => $post->status->value, 'is_pinned' => $post->is_pinned];

        if ($data['action'] === 'pin') {
            $post->update(['is_pinned' => ! $post->is_pinned]);
        } elseif ($data['action'] === 'hide') {
            $post->update(['status' => 'hidden']);
        } else {
            $post->update(['status' => 'visible']);
        }

        $audit->log(
            'study_group.post_'.$data['action'],
            $post,
            'Admin moderated a study group post: '.$data['action'],
            $before,
            ['status' => $post->fresh()->status->value, 'is_pinned' => $post->fresh()->is_pinned]
        );

        return back()->with('status', 'Post moderated.');
    }
}
