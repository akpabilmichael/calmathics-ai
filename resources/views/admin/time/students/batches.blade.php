@extends('layouts.admin')

@section('title', 'Student Sample Batches')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Student sample batches</h1>
            <p class="admin-subtitle">Group paper responses by school, programme, level and assessment date.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.students.index') }}" class="admin-btn admin-btn--outline">Back to responses</a>
            <a href="{{ route('admin.time.students.import') }}" class="admin-btn admin-btn--gold">Bulk import</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">{{ $errors->first() }}</div>
    @endif

    <div class="admin-two-col">
        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head"><h2 class="admin-card-title">Create a batch</h2></div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.time.students.batches.store') }}">
                    @csrf

                    <div class="admin-field">
                        <label for="school_id">School</label>
                        <select id="school_id" name="school_id" required>
                            <option value="">Select school</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" @selected((string) old('school_id') === (string) $school->id)>{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;">
                        <div class="admin-field">
                            <label for="academic_programme_id">Programme</label>
                            <select id="academic_programme_id" name="academic_programme_id">
                                <option value="">Not recorded</option>
                                @foreach($programmes as $programme)
                                    <option value="{{ $programme->id }}" @selected((string) old('academic_programme_id') === (string) $programme->id)>{{ $programme->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="admin-field">
                            <label for="level">Level</label>
                            <select id="level" name="level" required>
                                <option value="">Select level</option>
                                @foreach($levels as $key => $label)
                                    <option value="{{ $key }}" @selected(old('level') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;">
                        <div class="admin-field">
                            <label for="assessment_date">Assessment date</label>
                            <input type="date" id="assessment_date" name="assessment_date" value="{{ old('assessment_date', now()->toDateString()) }}" required>
                        </div>
                        <div class="admin-field">
                            <label for="expected_count">Expected sample</label>
                            <input type="number" id="expected_count" name="expected_count" min="0" value="{{ old('expected_count', 0) }}">
                        </div>
                    </div>

                    <div class="admin-field">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="2" style="width:100%;padding:10px 12px;border:1px solid #CFD8E8;border-radius:9px;background:#FBFCFE;font:inherit;font-size:13.5px;">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit" class="admin-btn admin-btn--primary">Create batch</button>
                </form>
            </div>
        </section>

        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head"><h2 class="admin-card-title">Batch guidance</h2></div>
            <div class="admin-card-body">
                <div class="time-note">
                    Create one batch per school, programme, level and assessment date. Bulk CSV imports can either
                    create a new batch automatically or add to an existing batch.
                </div>
                <ul style="margin:12px 0 0;padding-left:18px;color:var(--muted);font-size:12.5px;line-height:1.7;">
                    <li>Use the expected sample to monitor coverage in reports.</li>
                    <li>Keep the assessment date consistent with the paper forms.</li>
                    <li>Duplicate CSV rows are skipped within the same batch.</li>
                    <li>Student identities are never required.</li>
                </ul>
            </div>
        </section>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Batches</h2>
            <span class="admin-muted">{{ $batches->total() }} batch(es)</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>School</th>
                        <th>Programme</th>
                        <th>Level</th>
                        <th>Assessment date</th>
                        <th>Expected</th>
                        <th>Entered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($batches as $batch)
                        <tr>
                            <td>{{ $batch->school?->name ?? '—' }}</td>
                            <td>{{ $batch->programme?->name ?? '—' }}</td>
                            <td>{{ $levels[$batch->level] ?? $batch->level }}</td>
                            <td>{{ $batch->assessment_date?->format('j M Y') ?? '—' }}</td>
                            <td>{{ number_format($batch->expected_count) }}</td>
                            <td>{{ number_format($batch->assessments_count) }}</td>
                            <td>
                                <a href="{{ route('admin.time.students.index', ['school' => $batch->school_id, 'programme' => $batch->academic_programme_id, 'level' => $batch->level]) }}" class="admin-btn admin-btn--outline admin-btn--small">View responses</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="admin-empty">No batches recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination admin-card-body">{{ $batches->links() }}</div>
    </section>
</div>
@endsection
