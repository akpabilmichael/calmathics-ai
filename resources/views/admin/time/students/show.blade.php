@extends('layouts.admin')

@section('title', 'Student Response '.$assessment->response_code)

@php
    $student = $studentConfig;
    $scale = $student['confidence_scale'];
@endphp

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Student assessment</div>
            <h1 class="admin-title">{{ $assessment->response_code }}</h1>
            <p class="admin-subtitle">{{ $assessment->school?->name ?? '—' }} · {{ $assessment->programme?->name ?? 'Programme not recorded' }} · {{ $student['levels'][$assessment->level] ?? $assessment->level }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.students.index', ['school' => $assessment->school_id]) }}" class="admin-btn admin-btn--outline">Back to responses</a>
            <a href="{{ route('admin.time.students.edit', $assessment) }}" class="admin-btn admin-btn--primary">Edit response</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Level</div>
            <div class="admin-stat-value" style="font-size:20px;">{{ $student['levels'][$assessment->level] ?? '—' }}</div>
            <div class="admin-stat-note">SHS level</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Sex</div>
            <div class="admin-stat-value" style="font-size:20px;">{{ $student['sex'][$assessment->sex] ?? '—' }}</div>
            <div class="admin-stat-note">Student record</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Assessment date</div>
            <div class="admin-stat-value admin-stat-value--gold" style="font-size:20px;">{{ $assessment->assessment_date?->format('j M Y') ?? '—' }}</div>
            <div class="admin-stat-note">Paper survey</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Source</div>
            <div class="admin-stat-value" style="font-size:20px;">{{ $assessment->source === 'csv' ? 'CSV import' : 'Paper entry' }}</div>
            <div class="admin-stat-note">{{ $assessment->enteredBy?->name ?? 'System' }}</div>
        </div>
    </div>

    <section class="admin-card">
        <div class="admin-card-head"><h2 class="admin-card-title">Student and calculator information</h2></div>
        <div class="admin-card-body">
            <div class="admin-detail-grid">
                <div class="admin-detail"><div class="admin-detail-label">School</div><div class="admin-detail-value">{{ $assessment->school?->name ?? '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">District / region</div><div class="admin-detail-value">{{ $assessment->school?->locationLabel() ?: '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Programme</div><div class="admin-detail-value">{{ $assessment->programme?->name ?? '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Batch</div><div class="admin-detail-value">{{ $assessment->batch ? $assessment->batch->assessment_date?->format('j M Y') : '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Began using calculator seriously</div><div class="admin-detail-value">{{ $student['started_levels'][$assessment->started_level] ?? '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Still using SHS 1 calculator</div><div class="admin-detail-value">{{ $assessment->still_using_shs1_calculator === null ? '—' : ($assessment->still_using_shs1_calculator ? 'Yes' : 'No') }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">What happened to the calculator</div><div class="admin-detail-value">{{ $student['calculator_fates'][$assessment->calculator_fate] ?? '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Current calculator model</div><div class="admin-detail-value">{{ $models[$assessment->current_calculator_model] ?? '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">Calculator intended for WASSCE</div><div class="admin-detail-value">{{ $models[$assessment->wassce_calculator_model] ?? '—' }}</div></div>
                <div class="admin-detail"><div class="admin-detail-label">WASSCE section benefiting most</div><div class="admin-detail-value">{{ $student['wassce_sections'][$assessment->wassce_section] ?? '—' }}</div></div>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Reported confidence across the twenty-five areas</h2>
            <span class="admin-muted">Self-reported, not observed competency</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>#</th><th>Competency area</th><th>Rating</th><th>Label</th></tr>
                </thead>
                <tbody>
                    @foreach($student['competencies'] as $number => $competency)
                        @php $value = $assessment->{$competency['key']}; @endphp
                        <tr>
                            <td>{{ $number }}</td>
                            <td>{{ $competency['label'] }}</td>
                            <td><strong>{{ $value ?? '—' }}</strong></td>
                            <td>{{ $value ? ($scale[(int) $value] ?? '—') : 'Not answered' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="time-note">
        This record measures self-reported confidence and calculator experience. It does not demonstrate practical calculator competency. Any future practical demonstration must be recorded separately as observed competency.
    </div>
</div>
@endsection
