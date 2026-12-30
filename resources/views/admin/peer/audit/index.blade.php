@extends('layouts.admin')

@section('title', 'Peer Learning Audit Log')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Accountability</div>
            <h1 class="admin-title">Administration audit log</h1>
            <p class="admin-subtitle">A record of moderation, mentor decisions, student status changes, points adjustments and reward changes. Entries are read-only.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.students.index') }}" class="admin-btn admin-btn--outline">Manage students</a>
            <a href="{{ route('admin.peer.rewards.index') }}" class="admin-btn admin-btn--outline">Rewards</a>
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Filter audit entries</h2>
            <span class="admin-muted">{{ $logs->total() }} record(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.audit.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="action">Action</label>
                    <input type="text" id="action" name="action" value="{{ request('action') }}" placeholder="e.g. student.suspend">
                </div>
                <div class="admin-field">
                    <label for="actor">Administrator</label>
                    <input type="text" id="actor" name="actor" value="{{ request('actor') }}" placeholder="Admin name">
                </div>
                <div class="admin-field">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="{{ request('date') }}">
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
                </div>
            </form>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Audit entries</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>When</th>
                        <th>Administrator</th>
                        <th>Action</th>
                        <th>Target</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at?->format('M j, Y g:i A') }}</td>
                            <td>{{ $log->actor?->name ?? 'System' }}</td>
                            <td><span class="admin-badge admin-badge--info">{{ $log->action }}</span></td>
                            <td>
                                @if($log->auditable_type)
                                    <span class="admin-muted">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</span>
                                @else
                                    <span class="admin-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="admin-empty">No audit entries match these filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $logs->links() }}</div>
        </div>
    </section>
</div>
@endsection
