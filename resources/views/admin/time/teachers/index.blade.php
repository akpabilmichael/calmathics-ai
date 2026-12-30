@extends('layouts.admin')

@section('title', 'Teacher Assessments')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Teacher assessments</h1>
            <p class="admin-subtitle">Pre-training and post-training questionnaires, matched pairs and unmatched responses.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.teachers.export', request()->query()) }}" class="admin-btn admin-btn--gold">Export CSV</a>
            <a href="{{ route('admin.time.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Blank teacher questionnaires</h2>
            <span class="admin-muted">Staff-only downloads for printing or offline use.</span>
        </div>
        <div class="admin-card-body">
            <div class="admin-actions">
                <a href="{{ route('time.teacher.pre.pdf') }}" target="_blank" rel="noopener" class="admin-btn admin-btn--gold">Pre-training PDF</a>
                <a href="{{ route('time.teacher.pre.docx') }}" class="admin-btn admin-btn--primary">Pre-training DOCX</a>
                <a href="{{ route('time.teacher.post.pdf') }}" target="_blank" rel="noopener" class="admin-btn admin-btn--gold">Post-training PDF</a>
                <a href="{{ route('time.teacher.post.docx') }}" class="admin-btn admin-btn--primary">Post-training DOCX</a>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Filter teacher responses</h2>
            <span class="admin-muted">{{ $participants->total() }} participant(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.time.teachers.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Participant code</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="OPO-26-...">
                </div>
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
                    <label for="training">Training session</label>
                    <select id="training" name="training">
                        <option value="">All sessions</option>
                        @foreach($trainings as $training)
                            <option value="{{ $training->id }}" @selected((string) request('training') === (string) $training->id)>{{ $training->title }} — {{ $training->school?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-field">
                    <label for="status">Match status</label>
                    <select id="status" name="status">
                        <option value="">All</option>
                        <option value="matched" @selected(request('status') === 'matched')>Matched</option>
                        <option value="pre_only" @selected(request('status') === 'pre_only')>Pre only</option>
                        <option value="post_only" @selected(request('status') === 'post_only')>Post only</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
                </div>
            </form>
            <div class="admin-filter-foot">
                <a href="{{ route('admin.time.teachers.index') }}" class="admin-card-link">Reset filters</a>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Participants</h2>
            <span class="admin-muted">Most recent first</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>School</th>
                        <th>Training</th>
                        <th>Sex</th>
                        <th>Experience</th>
                        <th>Pre</th>
                        <th>Post</th>
                        <th>Match</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($participants as $participant)
                        <tr>
                            <td><strong>{{ $participant->participant_code }}</strong></td>
                            <td>{{ $participant->school?->name ?? '—' }}</td>
                            <td>{{ $participant->training?->title ?? '—' }}</td>
                            <td>{{ config('time.teacher.sex')[$participant->sex] ?? '—' }}</td>
                            <td>{{ config('time.teacher.experience_bands')[$participant->experience_band] ?? '—' }}</td>
                            <td>{{ $participant->preAssessment?->submitted_at?->format('j M Y') ?? '—' }}</td>
                            <td>{{ $participant->postAssessment?->submitted_at?->format('j M Y') ?? '—' }}</td>
                            <td>
                                <span class="time-tag {{ $participant->match_status === 'matched' ? 'time-tag--matched' : ($participant->match_status === 'unmatched_post' ? 'time-tag--post' : 'time-tag--pre') }}">
                                    {{ $participant->matchLabel() }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-actions-cell">
                                    <a href="{{ route('admin.time.teachers.show', $participant) }}" class="admin-btn admin-btn--outline admin-btn--small">View</a>
                                    <a href="{{ route('admin.time.teachers.edit', $participant) }}" class="admin-btn admin-btn--outline admin-btn--small">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="admin-empty">No teacher responses found for these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination admin-card-body">{{ $participants->links() }}</div>
    </section>
</div>
@endsection
