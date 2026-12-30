@extends('layouts.admin')

@section('title', 'Peer Learning Group')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Study group</div>
            <h1 class="admin-title">{{ $group->name }}</h1>
            <p class="admin-subtitle">{{ $group->subject?->name }} &middot; {{ $group->visibility->label() }} &middot; owned by {{ $group->owner?->peerProfile?->display_name ?? $group->owner?->name }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.groups.index') }}" class="admin-btn admin-btn--outline">Back to groups</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Group details</h2>
                <span class="admin-badge admin-badge--{{ $group->status->tone() === 'success' ? 'success' : ($group->status->tone() === 'danger' ? 'danger' : 'neutral') }}">{{ $group->status->label() }}</span>
            </div>
            <div class="admin-card-body">
                <div class="admin-detail-grid">
                    <div class="admin-detail"><div class="admin-detail-label">Owner</div><div class="admin-detail-value">{{ $group->owner?->name }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Subject</div><div class="admin-detail-value">{{ $group->subject?->name }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Members</div><div class="admin-detail-value">{{ $group->activeMembers->count() }} / {{ $group->max_members }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Created</div><div class="admin-detail-value">{{ $group->created_at?->format('M j, Y') }}</div></div>
                </div>

                <div class="admin-mini-title" style="margin-top:16px;">Description</div>
                <p class="admin-muted" style="white-space:pre-line;font-size:13px;line-height:1.7;">{{ $group->description }}</p>

                @if($group->objectives)
                    <div class="admin-mini-title" style="margin-top:16px;">Objectives</div>
                    <p class="admin-muted" style="white-space:pre-line;font-size:13px;line-height:1.7;">{{ $group->objectives }}</p>
                @endif
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Moderate group</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.peer.groups.status', $group) }}">
                    @csrf
                    @method('PATCH')
                    <div class="admin-field">
                        <label for="decision">Decision</label>
                        <select id="decision" name="decision" required>
                            <option value="activate">Activate</option>
                            <option value="archive">Archive</option>
                            <option value="suspend">Suspend</option>
                        </select>
                    </div>
                    <div class="admin-field" style="margin-top:10px;">
                        <label for="reason">Reason</label>
                        <input type="text" id="reason" name="reason" maxlength="1000" placeholder="Required for suspension">
                    </div>
                    <div class="admin-actions-row">
                        <button type="submit" class="admin-btn admin-btn--primary">Update group</button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Members</h2>
            <span class="admin-muted">{{ $group->activeMembers->count() }} active</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>School</th>
                        <th>Role</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($group->activeMembers as $member)
                        <tr>
                            <td>{{ $member->user?->peerProfile?->display_name ?? $member->user?->name }}<br><span class="admin-muted">&#64;{{ $member->user?->peerProfile?->handle ?? '—' }}</span></td>
                            <td>{{ $member->user?->peerProfile?->school?->name ?? '—' }}</td>
                            <td>{{ $member->role?->label() }}</td>
                            <td>{{ $member->joined_at?->format('M j, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Posts and comments</h2>
            <span class="admin-muted">{{ $group->posts->count() }} post(s)</span>
        </div>
        <div class="admin-card-body">
            @if($group->posts->isEmpty())
                <div class="admin-empty">No posts in this group.</div>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Author</th>
                                <th>Post</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Moderate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($group->posts as $post)
                                <tr>
                                    <td>{{ $post->author?->peerProfile?->display_name ?? $post->author?->name }}</td>
                                    <td style="max-width:520px;">
                                        <div style="white-space:pre-line;">{{ $post->body }}</div>
                                        @if($post->comments->isNotEmpty())
                                            <div class="admin-muted" style="margin-top:8px;font-size:11px;text-transform:uppercase;letter-spacing:0.06em;">Comments</div>
                                            @foreach($post->comments as $comment)
                                                <div class="admin-muted" style="margin-top:5px;white-space:pre-line;">
                                                    <strong>{{ $comment->user?->peerProfile?->display_name ?? $comment->user?->name }}:</strong> {{ $comment->body }}
                                                    @if(! $comment->isVisible())
                                                        <span class="admin-badge admin-badge--danger">Hidden</span>
                                                    @endif
                                                    <form method="POST" action="{{ route('admin.peer.comments.moderate', $comment) }}" class="admin-inline-form" style="margin-top:4px;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="action" value="{{ $comment->isVisible() ? 'hide' : 'show' }}">
                                                        <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">{{ $comment->isVisible() ? 'Hide comment' : 'Show comment' }}</button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>{{ $post->type?->label() }}</td>
                                    <td>
                                        <span class="admin-badge admin-badge--{{ $post->isVisible() ? 'success' : 'danger' }}">{{ $post->isVisible() ? 'Visible' : 'Hidden' }}</span>
                                        @if($post->is_pinned)<br><span class="admin-badge admin-badge--info">Pinned</span>@endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.peer.groups.posts.moderate', [$group, $post]) }}" class="admin-inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <select name="action" class="admin-btn admin-btn--outline admin-btn--small">
                                                <option value="pin">{{ $post->is_pinned ? 'Unpin' : 'Pin' }}</option>
                                                <option value="{{ $post->isVisible() ? 'hide' : 'show' }}">{{ $post->isVisible() ? 'Hide' : 'Show' }}</option>
                                            </select>
                                            <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">Apply</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
