@extends('layouts.admin')

@section('title', 'Student Import Preview')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Import preview</h1>
            <p class="admin-subtitle">{{ number_format($import['valid_count']) }} valid row(s) · {{ number_format($import['error_count']) }} row(s) with errors</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.students.import') }}" class="admin-btn admin-btn--outline">Upload another file</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Rows read</div>
            <div class="admin-stat-value">{{ number_format(count($import['rows'])) }}</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Valid</div>
            <div class="admin-stat-value admin-stat-value--blue">{{ number_format($import['valid_count']) }}</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Errors</div>
            <div class="admin-stat-value" style="color: var(--danger);">{{ number_format($import['error_count']) }}</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Batch</div>
            <div class="admin-stat-value admin-stat-value--gold" style="font-size:18px;">{{ ($import['meta']['batch_id'] ?? null) ? 'Existing' : 'New batch' }}</div>
        </div>
    </div>

    @if($import['valid_count'] > 0)
        <section class="admin-card">
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.time.students.import.store') }}">
                    @csrf
                    <div class="time-note" style="margin-bottom:14px;">
                        The {{ number_format($import['valid_count']) }} valid row(s) will be saved as anonymous student responses. Rows with errors will be skipped.
                    </div>
                    <button type="submit" class="admin-btn admin-btn--primary">Import {{ number_format($import['valid_count']) }} valid response(s)</button>
                </form>
            </div>
        </section>
    @else
        <div class="admin-alert admin-alert--danger">There are no valid rows to import. Correct the errors and upload the file again.</div>
    @endif

    @if($import['error_count'] > 0)
        <section class="admin-card">
            <div class="admin-card-head"><h2 class="admin-card-title">Rows with errors</h2></div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead><tr><th>CSV line</th><th>Errors</th></tr></thead>
                    <tbody>
                        @foreach($import['rows'] as $row)
                            @if($row['errors'] !== [])
                                <tr>
                                    <td>{{ $row['line'] }}</td>
                                    <td>
                                        <ul style="margin:0;padding-left:18px;">
                                            @foreach($row['errors'] as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Valid rows preview</h2>
            <span class="admin-muted">First 15 rows</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Line</th>
                        <th>Sex</th>
                        <th>Started</th>
                        <th>Still using</th>
                        <th>Current model</th>
                        <th>WASSCE model</th>
                        <th>Section</th>
                    </tr>
                </thead>
                <tbody>
                    @php $shown = 0; @endphp
                    @foreach($import['rows'] as $row)
                        @if($row['errors'] === [] && $shown < 15)
                            @php $shown++; @endphp
                            <tr>
                                <td>{{ $row['line'] }}</td>
                                <td>{{ config('time.student.sex')[$row['data']['sex']] ?? $row['data']['sex'] }}</td>
                                <td>{{ $row['data']['started_level'] ? (config('time.student.started_levels')[$row['data']['started_level']] ?? $row['data']['started_level']) : '—' }}</td>
                                <td>{{ $row['data']['still_using_shs1_calculator'] === null ? '—' : ($row['data']['still_using_shs1_calculator'] ? 'Yes' : 'No') }}</td>
                                <td>{{ config('time.calculator_models')[$row['data']['current_calculator_model']] ?? '—' }}</td>
                                <td>{{ config('time.calculator_models')[$row['data']['wassce_calculator_model']] ?? '—' }}</td>
                                <td>{{ config('time.student.wassce_sections')[$row['data']['wassce_section']] ?? '—' }}</td>
                            </tr>
                        @endif
                    @endforeach

                    @if($shown === 0)
                        <tr><td colspan="7" class="admin-empty">No valid rows.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
