@extends('layouts.admin')

@section('title', 'TiME Reports')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Reports and analytics</h1>
            <p class="admin-subtitle">Individual school reports and overall TiME programme reports with verified statistics, AI-assisted interpretation, PDF and DOCX download.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
            <a href="{{ route('admin.time.reports.create') }}" class="admin-btn admin-btn--primary">New report</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Filter reports</h2>
            <span class="admin-muted">{{ $reports->total() }} report(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.time.reports.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="type">Type</label>
                    <select id="type" name="type">
                        <option value="">All types</option>
                        <option value="school" @selected(request('type') === 'school')>School reports</option>
                        <option value="programme" @selected(request('type') === 'programme')>Programme reports</option>
                    </select>
                </div>
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All statuses</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                        <option value="data_ready" @selected(request('status') === 'data_ready')>Data ready</option>
                        <option value="finalised" @selected(request('status') === 'finalised')>Finalised</option>
                    </select>
                </div>
                <div></div>
                <div><button type="submit" class="admin-btn admin-btn--primary">Apply filters</button></div>
            </form>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Reports</h2>
            <span class="admin-muted">Most recent first</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Report</th>
                        <th>Type</th>
                        <th>Period</th>
                        <th>Status</th>
                        <th>AI</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td>
                                <a href="{{ route('admin.time.reports.show', $report) }}" class="admin-row-link">{{ $report->title }}</a><br>
                                <span class="admin-muted">{{ $report->school?->name ?? 'Programme-wide' }}</span>
                            </td>
                            <td>
                                {{ $report->typeLabel() }}<br>
                                <span class="admin-muted">{{ $report->styleLabel() }}</span>
                            </td>
                            <td>{{ $report->periodLabel() }}</td>
                            <td><span class="time-tag {{ $report->status === 'finalised' ? 'time-tag--final' : '' }}">{{ $report->statusLabel() }}</span></td>
                            <td>
                                @if($report->ai_sections)
                                    <span class="time-tag time-tag--matched">{{ $report->ai_status === 'fallback' ? 'Fallback' : 'Ready' }}</span>
                                @else
                                    <span class="time-tag">Not generated</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions-cell">
                                    <a href="{{ route('admin.time.reports.show', $report) }}" class="admin-btn admin-btn--outline admin-btn--small">Open</a>
                                    @if($report->data_snapshot)
                                        <a href="{{ route('admin.time.reports.preview', $report) }}" target="_blank" rel="noopener" class="admin-btn admin-btn--outline admin-btn--small">Preview</a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.time.reports.destroy', $report) }}" onsubmit="return confirm('Delete this report and its generated files?');" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn admin-btn--danger admin-btn--small">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="admin-empty">No reports yet. Create the first report.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination admin-card-body">{{ $reports->links() }}</div>
    </section>
</div>
@endsection
