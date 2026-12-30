<?php

namespace App\Http\Controllers\Peer;

use App\Enums\Peer\GroupMemberStatus;
use App\Enums\Peer\GroupStatus;
use App\Enums\Peer\GroupVisibility;
use App\Http\Controllers\Controller;
use App\Http\Requests\Peer\StoreGroupPostRequest;
use App\Http\Requests\Peer\StoreStudyGroupRequest;
use App\Models\CurriculumSubject;
use App\Models\Peer\StudyGroup;
use App\Models\Peer\StudyGroupInvite;
use App\Models\Peer\StudyGroupPost;
use App\Services\Peer\StudyGroupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyGroupController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = StudyGroup::query()
            ->with(['owner.peerProfile', 'subject', 'school', 'region'])
            ->withCount('activeMembers')
            ->withExists(['members as is_member' => fn ($query) => $query->where('user_id', $user->id)->where('status', GroupMemberStatus::Active->value)])
            ->where('status', GroupStatus::Active->value)
            ->where(function ($query) use ($user) {
                $query->where('visibility', GroupVisibility::Public->value)
                    ->orWhereHas('members', fn ($query) => $query->where('user_id', $user->id)->where('status', GroupMemberStatus::Active->value));
            });

        if ($request->filled('subject_id')) {
            $query->where('curriculum_subject_id', $request->integer('subject_id'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('mine')) {
            $query->whereHas('members', fn ($query) => $query->where('user_id', $user->id)->where('status', GroupMemberStatus::Active->value));
        }

        return view('peer.groups.index', [
            'groups' => $query->latest()->paginate(12)->withQueryString(),
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
            'filters' => [
                'subject_id' => $request->input('subject_id'),
                'search' => $request->input('search'),
                'mine' => $request->boolean('mine'),
            ],
        ]);
    }

    public function create(): View
    {
        return view('peer.groups.create', [
            'subjects' => CurriculumSubject::query()->active()->ordered()->get(),
        ]);
    }

    public function store(StoreStudyGroupRequest $request, StudyGroupService $groups): RedirectResponse
    {
        $group = $groups->create($request->user()->peerProfile, $request->validated());

        return redirect()
            ->route('peer.groups.show', $group)
            ->with('status', 'Study group created. Invite students from other schools to join.');
    }

    public function show(Request $request, StudyGroup $group): View
    {
        Gate::authorize('view', $group);

        $group->load([
            'owner.peerProfile',
            'subject',
            'school',
            'region',
            'activeMembers.user.peerProfile',
        ]);

        $user = $request->user();
        $canModerate = Gate::allows('moderate', $group);

        $posts = $group->posts()
            ->when(! $canModerate, fn ($query) => $query->visible())
            ->with([
                'author.peerProfile',
                'comments' => fn ($query) => $query->visible()->with('user.peerProfile')->oldest(),
            ])
            ->orderByDesc('is_pinned')
            ->latest()
            ->get();

        $group->setRelation('posts', $posts);

        return view('peer.groups.show', [
            'group' => $group,
            'membership' => $group->membershipFor($user),
            'canPost' => Gate::allows('post', $group),
            'canModerate' => $canModerate,
            'canJoin' => ! $group->isMember($user) && $group->status === GroupStatus::Active,
            'invite' => $group->canModerate($user)
                ? $group->invites()
                    ->where('uses_count', '<', 10)
                    ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                    ->latest()
                    ->first()
                : null,
        ]);
    }

    public function join(StudyGroup $group, StudyGroupService $groups): RedirectResponse
    {
        Gate::authorize('join', $group);

        $groups->join($group, request()->user());

        return redirect()
            ->route('peer.groups.show', $group)
            ->with('status', 'You joined the study group.');
    }

    public function leave(StudyGroup $group, StudyGroupService $groups): RedirectResponse
    {
        Gate::authorize('leave', $group);

        $groups->leave($group, request()->user());

        return redirect()
            ->route('peer.groups.index')
            ->with('status', 'You left the study group.');
    }

    public function post(StoreGroupPostRequest $request, StudyGroup $group, StudyGroupService $groups): RedirectResponse
    {
        Gate::authorize('post', $group);

        $groups->post($group, $request->user(), $request->validated());

        return back()->with('status', 'Post added to the group.');
    }

    public function invite(StudyGroup $group, StudyGroupService $groups): RedirectResponse
    {
        Gate::authorize('invite', $group);

        $invite = $groups->invite($group, request()->user());

        return back()
            ->with('status', 'Invite link generated. Share it with students from other schools.')
            ->with('group_invite_token', $invite->token);
    }

    public function moderatePost(
        Request $request,
        StudyGroup $group,
        StudyGroupPost $post,
        StudyGroupService $groups
    ): RedirectResponse {
        abort_unless((int) $post->peer_study_group_id === (int) $group->id, 404);
        Gate::authorize('moderate', $group);

        $data = $request->validate([
            'action' => ['required', Rule::in(['pin', 'hide', 'show'])],
        ]);

        $groups->moderatePost($post, $request->user(), $data['action']);

        return back()->with('status', 'Post updated.');
    }

    public function archive(StudyGroup $group, StudyGroupService $groups): RedirectResponse
    {
        Gate::authorize('archive', $group);

        $groups->archive($group, request()->user());

        return redirect()
            ->route('peer.groups.index')
            ->with('status', 'Study group archived.');
    }

    public function showInvite(Request $request, string $token): View|RedirectResponse
    {
        $invite = StudyGroupInvite::query()->where('token', $token)->with('group.subject', 'group.owner.peerProfile')->first();

        if (! $invite || ! $invite->isValid() || ! $invite->group?->status->isActive()) {
            return redirect()->route('peer.groups.index')->with('error', 'That invitation link is invalid or has expired.');
        }

        if ($invite->group->isMember($request->user())) {
            return redirect()->route('peer.groups.show', $invite->group);
        }

        return view('peer.groups.join', [
            'invite' => $invite,
            'group' => $invite->group,
        ]);
    }

    public function acceptInvite(Request $request, string $token, StudyGroupService $groups): RedirectResponse
    {
        $invite = StudyGroupInvite::query()->where('token', $token)->with('group')->first();

        if (! $invite || ! $invite->isValid() || ! $invite->group?->status->isActive()) {
            return redirect()->route('peer.groups.index')->with('error', 'That invitation link is invalid or has expired.');
        }

        $groups->join($invite->group, $request->user(), $invite);

        return redirect()
            ->route('peer.groups.show', $invite->group)
            ->with('status', 'You joined the study group.');
    }
}
