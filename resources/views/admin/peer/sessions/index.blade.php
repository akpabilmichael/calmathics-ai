@extends('layouts.admin')

@section('title', 'Peer Learning Sessions')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Monitoring</div>
            <h1 class="admin-title">Mentoring sessions</h1>
            <p class="admin-subtitle">Monitor structured sessions and their moderated message threads. Open a session to review participants, messages and feedback.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.reports.index') }}" class="admin-btn admin-btn--outline">Reports queue</a>
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Sessions</h2>
            <span class="admin-muted">{{ $sessions->total() }} session(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.sessions.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search title</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Session title">
                </div>
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All statuses</option>
                        @foreach(\App\Enums\Peer\SessionStatus::cases() as $status)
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
            <h2 class="admin-card-title">Session records</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Session</th>
                        <th>Mentor</th>
                        <th>Participants</th>
                        <th>Subject</th>
                        <th>Scheduled</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $session)
                        <tr>
                            <td><strong>{{ $session->title }}</strong><br><span class="admin-muted">#{{ $session->id }}</span></td>
                            <td>{{ $session->mentor?->peerProfile?->display_name ?? $session->mentor?->name ?? '—' }}</td>
                            <td>
                                @foreach($session->participants as $participant)
                                    <span class="admin-muted">{{ $participant->user?->peerProfile?->display_name ?? $participant->user?->name }} ({{ $participant->role?->label() }})</span>@if(! $loop->last)<br>@endif
                                @endforeach
                            </td>
                            <td>{{ $session->subject?->name ?? '—' }}</td>
                            <td>{{ $session->scheduled_start_at?->format('M j, Y g:i A') }}</td>
                            <td><span class="admin-badge admin-badge--{{ $session->status->tone() === 'success' ? 'success' : ($session->status->tone() === 'danger' ? 'danger' : ($session->status->tone() === 'warning' ? 'warning' : 'info')) }}">{{ $session->status->label() }}</span></td>
                            <td><a href="{{ route('admin.peer.sessions.show', $session) }}" class="admin-row-link">Open</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-empty">No mentoring sessions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $sessions->links() }}</div>
        </div>
    </section>
</div>
@endsection
