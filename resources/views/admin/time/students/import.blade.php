@extends('layouts.admin')

@section('title', 'Import Student Responses')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Bulk import student papers</h1>
            <p class="admin-subtitle">Upload a CSV file of completed paper questionnaires. The file is validated before anything is saved.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.students.index') }}" class="admin-btn admin-btn--outline">Back to responses</a>
            <a href="{{ route('admin.time.students.template') }}" class="admin-btn admin-btn--gold">Download CSV template</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">{{ $errors->first() }}</div>
    @endif

    <div class="admin-two-col">
        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head"><h2 class="admin-card-title">Import details</h2></div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.time.students.import.preview') }}" enctype="multipart/form-data">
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
                            <label for="level">SHS level</label>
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
                            <label for="batch_id">Existing batch <span style="color:var(--muted);font-weight:500;">(optional)</span></label>
                            <select id="batch_id" name="batch_id">
                                <option value="">Create a new batch</option>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch->id }}" @selected((string) old('batch_id') === (string) $batch->id)>
                                        {{ $batch->school?->name }} — {{ $levels[$batch->level] ?? $batch->level }} — {{ $batch->assessment_date?->format('j M Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="admin-field">
                        <label for="file">CSV file</label>
                        <input type="file" id="file" name="file" accept=".csv,text/csv" required>
                        @error('file') <p class="t-error">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="admin-btn admin-btn--primary">Validate and preview</button>
                </form>
            </div>
        </section>

        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head"><h2 class="admin-card-title">CSV format</h2></div>
            <div class="admin-card-body">
                <p class="admin-muted" style="font-size:12.5px;line-height:1.7;">Download the template and keep its header row. Each row is one student. The school, programme, level and assessment date come from the form above, so they do not need to be repeated in every row.</p>

                <div class="admin-mini-title">Required column</div>
                <p style="font-size:12.5px;"><code>sex</code> — male or female</p>

                <div class="admin-mini-title">Optional columns</div>
                <p style="font-size:12.5px;line-height:1.7;">
                    <code>started_level</code>, <code>still_using_shs1_calculator</code> (yes/no),
                    <code>calculator_fate</code>, <code>current_calculator_model</code>,
                    <code>wassce_calculator_model</code>, <code>wassce_section</code>,
                    <code>competency_1</code> to <code>competency_25</code> (1–5).
                </p>

                <div class="time-note" style="margin-top:12px;">
                    Rows with errors are shown in the preview and are not imported. Duplicate rows within the same batch are skipped using a row hash.
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
