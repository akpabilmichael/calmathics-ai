@extends('layouts.admin')

@section('title', 'Student Assessments')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Student assessments</h1>
            <p class="admin-subtitle">Paper-survey responses entered by coordinators. Student records are anonymous and use response codes.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.students.create') }}" class="admin-btn admin-btn--primary">Add response</a>
            <a href="{{ route('admin.time.students.import') }}" class="admin-btn admin-btn--gold">Bulk import</a>
            <a href="{{ route('admin.time.students.batches') }}" class="admin-btn admin-btn--outline">Sample batches</a>
            <a href="{{ route('time.student.paper.pdf') }}" class="admin-btn admin-btn--gold" target="_blank" rel="noopener">Paper PDF</a>
            <a href="{{ route('time.student.paper.docx') }}" class="admin-btn admin-btn--primary" target="_blank" rel="noopener">Paper DOCX</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="admin-alert admin-alert--danger">{{ $errors->first() }}</div>
    @endif

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Filter responses</h2>
            <span class="admin-muted">{{ number_format($total) }} response(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.time.students.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="school">School</label>
                    <select id="school" name="school">
                        <option value="">All schools</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" @selected((string) request('school') === (string) $school->id)>{{ $school->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-field">
                    <label for="programme">Programme</label>
                    <select id="programme" name="programme">
                        <option value="">All programmes</option>
                        @foreach($programmes as $programme)
                            <option value="{{ $programme->id }}" @selected((string) request('programme') === (string) $programme->id)>{{ $programme->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-field">
                    <label for="level">Level</label>
                    <select id="level" name="level">
                        <option value="">All levels</option>
                        @foreach($levels as $key => $label)
                            <option value="{{ $key }}" @selected(request('level') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-field">
                    <label for="from">From</label>
                    <input type="date" id="from" name="from" value="{{ request('from') }}">
                </div>
                <div class="admin-field">
                    <label for="to">To</label>
                    <input type="date" id="to" name="to" value="{{ request('to') }}">
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
                </div>
            </form>
            <div class="admin-filter-foot">
                <a href="{{ route('admin.time.students.index') }}" class="admin-card-link">Reset filters</a>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Responses</h2>
            <span class="admin-muted">Most recent assessment first</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Response code</th>
                        <th>School</th>
                        <th>Programme</th>
                        <th>Level</th>
                        <th>Sex</th>
                        <th>Date</th>
                        <th>Source</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assessments as $assessment)
                        <tr>
                            <td><strong>{{ $assessment->response_code }}</strong></td>
                            <td>{{ $assessment->school?->name ?? '—' }}</td>
                            <td>{{ $assessment->programme?->name ?? '—' }}</td>
                            <td>{{ $levels[$assessment->level] ?? $assessment->level }}</td>
                            <td>{{ config('time.student.sex')[$assessment->sex] ?? '—' }}</td>
                            <td>{{ $assessment->assessment_date?->format('j M Y') ?? '—' }}</td>
                            <td><span class="time-tag">{{ $assessment->source === 'csv' ? 'CSV import' : 'Paper entry' }}</span></td>
                            <td>
                                <div class="admin-actions-cell">
                                    <a href="{{ route('admin.time.students.show', $assessment) }}" class="admin-btn admin-btn--outline admin-btn--small">View</a>
                                    <a href="{{ route('admin.time.students.edit', $assessment) }}" class="admin-btn admin-btn--outline admin-btn--small">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="admin-empty">No student responses found. Add a response or import a CSV file.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination admin-card-body">{{ $assessments->links() }}</div>
    </section>
</div>
@endsection
