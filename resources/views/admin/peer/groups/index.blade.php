@extends('layouts.admin')

@section('title', 'Peer Learning Groups')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Collaboration</div>
            <h1 class="admin-title">Study groups</h1>
            <p class="admin-subtitle">Monitor groups, membership and posts. Suspending a group prevents new posts while preserving records for moderation.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Group directory</h2>
            <span class="admin-muted">{{ $groups->total() }} group(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.groups.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Group name">
                </div>
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All statuses</option>
                        @foreach(\App\Enums\Peer\GroupStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
                </div>
            </form>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Groups</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Group</th>
                        <th>Owner</th>
                        <th>Subject</th>
                        <th>Members</th>
                        <th>Visibility</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groups as $group)
                        <tr>
                            <td>
                                <strong>{{ $group->name }}</strong><br>
                                <span class="admin-muted">{{ \Illuminate\Support\Str::limit($group->description, 70) }}</span>
                            </td>
                            <td>{{ $group->owner?->peerProfile?->display_name ?? $group->owner?->name ?? '—' }}</td>
                            <td>{{ $group->subject?->name ?? '—' }}</td>
                            <td>{{ $group->active_members_count }} / {{ $group->max_members }}</td>
                            <td>{{ $group->visibility->label() }}</td>
                            <td><span class="admin-badge admin-badge--{{ $group->status->tone() === 'success' ? 'success' : ($group->status->tone() === 'danger' ? 'danger' : 'neutral') }}">{{ $group->status->label() }}</span></td>
                            <td>{{ $group->created_at?->format('M j, Y') }}</td>
                            <td><a href="{{ route('admin.peer.groups.show', $group) }}" class="admin-row-link">Review</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-empty">No study groups found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $groups->links() }}</div>
        </div>
    </section>
</div>
@endsection
