@extends('layouts.admin')

@section('title', 'Peer Learning Reports')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Safeguarding</div>
            <h1 class="admin-title">Reports and moderation</h1>
            <p class="admin-subtitle">Review student reports, inspect the reported content and record a resolution. Urgent reports are prioritised.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.sessions.index') }}" class="admin-btn admin-btn--outline">Monitor sessions</a>
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Report queue</h2>
            <span class="admin-muted">{{ $openCount }} open &middot; {{ $reports->total() }} total</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.reports.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All statuses</option>
                        @foreach(\App\Enums\Peer\ReportStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-field">
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <option value="">All categories</option>
                        @foreach(\App\Enums\Peer\ReportCategory::cases() as $category)
                            <option value="{{ $category->value }}" @selected(request('category') === $category->value)>{{ $category->label() }}</option>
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
            <h2 class="admin-card-title">Reports</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Priority</th>
                        <th>Reporter</th>
                        <th>Reported user</th>
                        <th>Target</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td><strong>{{ $report->category->label() }}</strong></td>
                            <td><span class="admin-badge admin-badge--{{ $report->priority->tone() === 'danger' ? 'danger' : 'neutral' }}">{{ $report->priority->label() }}</span></td>
                            <td>{{ $report->reporter?->name ?? '—' }}</td>
                            <td>{{ $report->reportedUser?->name ?? '—' }}</td>
                            <td><span class="admin-muted">{{ class_basename($report->reportable_type ?? '—') }}</span></td>
                            <td>{{ $report->created_at?->format('M j, Y g:i A') }}</td>
                            <td><span class="admin-badge admin-badge--{{ $report->status->tone() === 'success' ? 'success' : ($report->status->tone() === 'danger' ? 'danger' : ($report->status->tone() === 'warning' ? 'warning' : 'info')) }}">{{ $report->status->label() }}</span></td>
                            <td><a href="{{ route('admin.peer.reports.show', $report) }}" class="admin-row-link">Review</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-empty">No reports found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $reports->links() }}</div>
        </div>
    </section>
</div>
@endsection
