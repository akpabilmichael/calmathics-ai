@extends('layouts.admin')

@section('title', 'TiME Dashboard')

@section('content')
<div class="admin-page">
    <div class="time-hero">
        <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:16px;">
            <div>
                <span class="admin-eyebrow">CalMathics TiME</span>
                <h1>Assessment and reporting dashboard</h1>
                <p>Track schools, training sessions, teacher pre/post questionnaires, the student paper sample and final reports.</p>
            </div>
            <div class="admin-actions">
                <a href="{{ route('admin.time.reports.create') }}" class="admin-btn admin-btn--gold">New report</a>
                <a href="{{ route('admin.time.trainings.create') }}" class="admin-btn admin-btn--outline">Add training</a>
            </div>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Schools reached</div>
            <div class="admin-stat-value admin-stat-value--blue">{{ number_format($schoolCount) }}</div>
            <div class="admin-stat-note">{{ number_format($availableSchools) }} schools in the directory</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Teachers reached</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ number_format($teacherCount) }}</div>
            <div class="admin-stat-note">{{ number_format($preCount) }} pre · {{ number_format($postCount) }} post</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Students assessed</div>
            <div class="admin-stat-value">{{ number_format($studentCount) }}</div>
            <div class="admin-stat-note">Paper survey entries</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Training sessions</div>
            <div class="admin-stat-value">{{ number_format($trainingCount) }}</div>
            <div class="admin-stat-note">{{ number_format($completedTrainings) }} completed</div>
        </div>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Matched pairs</div>
            <div class="admin-stat-value admin-stat-value--blue">{{ number_format($matchedCount) }}</div>
            <div class="admin-stat-note">Pre and post by participant code</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Pre only</div>
            <div class="admin-stat-value">{{ number_format($preOnlyCount) }}</div>
            <div class="admin-stat-note">Awaiting post questionnaire</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Post only</div>
            <div class="admin-stat-value">{{ number_format($postOnlyCount) }}</div>
            <div class="admin-stat-note">Unmatched responses</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Reports</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ number_format($reportCount) }}</div>
            <div class="admin-stat-note">{{ number_format($finalisedReports) }} finalised</div>
        </div>
    </div>

    <div class="time-quick-grid">
        <a href="{{ route('admin.time.schools.create') }}" class="time-quick">
            <strong>Add a school</strong>
            <span>Enrol a school and record its programme coordinator.</span>
        </a>
        <a href="{{ route('admin.time.teachers.index') }}" class="time-quick">
            <strong>Teacher responses</strong>
            <span>Review pre/post questionnaires, matched pairs and CSV export.</span>
        </a>
        <a href="{{ route('admin.time.students.import') }}" class="time-quick">
            <strong>Import student papers</strong>
            <span>Bulk-enter completed paper questionnaires from a CSV file.</span>
        </a>
        <a href="{{ route('time.student.paper.pdf') }}" class="time-quick" target="_blank" rel="noopener">
            <strong>Print paper form</strong>
            <span>Download the blank student questionnaire for the sample.</span>
        </a>
    </div>

    <div class="admin-two-col">
        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Schools in the programme</h2>
                <a href="{{ route('admin.time.schools.index') }}" class="admin-card-link">Manage schools</a>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table time-table-compact">
                    <thead>
                        <tr>
                            <th>School</th>
                            <th>Teachers</th>
                            <th>Students</th>
                            <th>Sessions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schools as $profile)
                            <tr>
                                <td>
                                    <strong>{{ $profile->school?->name ?? '—' }}</strong><br>
                                    <span class="admin-muted">{{ $profile->school?->locationLabel() ?: 'No location recorded' }}</span>
                                </td>
                                <td>{{ number_format($teacherTotals[$profile->school_id] ?? 0) }}</td>
                                <td>{{ number_format($studentTotals[$profile->school_id] ?? 0) }}</td>
                                <td>{{ number_format($profile->trainings_count ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="admin-empty">No TiME schools yet. Add the first school to begin.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div>
            <section class="admin-card" style="margin-top:0;">
                <div class="admin-card-head">
                    <h2 class="admin-card-title">Recent training sessions</h2>
                    <a href="{{ route('admin.time.trainings.index') }}" class="admin-card-link">View all</a>
                </div>
                <div class="admin-table-wrap">
                    <table class="admin-table time-table-compact">
                        <thead>
                            <tr><th>Session</th><th>School</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse($recentTrainings as $training)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.time.trainings.show', $training) }}" class="admin-row-link">{{ $training->title }}</a><br>
                                        <span class="admin-muted">{{ $training->starts_at?->format('j M Y') ?? 'Date not set' }}</span>
                                    </td>
                                    <td>{{ $training->school?->name ?? '—' }}</td>
                                    <td><span class="time-tag">{{ $training->statusLabel() }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="admin-empty">No training sessions recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="admin-card">
                <div class="admin-card-head">
                    <h2 class="admin-card-title">Recent reports</h2>
                    <a href="{{ route('admin.time.reports.index') }}" class="admin-card-link">View all</a>
                </div>
                <div class="admin-table-wrap">
                    <table class="admin-table time-table-compact">
                        <thead><tr><th>Report</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentReports as $report)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.time.reports.show', $report) }}" class="admin-row-link">{{ $report->title }}</a><br>
                                        <span class="admin-muted">{{ $report->typeLabel() }}</span>
                                    </td>
                                    <td><span class="time-tag {{ $report->status === 'finalised' ? 'time-tag--final' : '' }}">{{ $report->statusLabel() }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="admin-empty">No reports created yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <section class="admin-card">
        <div class="admin-card-body">
            <div class="time-note">
                <strong>Data separation:</strong> teacher familiarity, student confidence and future observed practical competency are analysed and reported separately. Matched pre/post comparisons only use participants with both questionnaires.
            </div>
        </div>
    </section>
</div>
@endsection
