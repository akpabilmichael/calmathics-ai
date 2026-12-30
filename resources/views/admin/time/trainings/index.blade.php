@extends('layouts.admin')

@section('title', 'TiME Training Sessions')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Training sessions</h1>
            <p class="admin-subtitle">Plan pre-training and post-training sessions, monitor attendance and share the teacher questionnaire links.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
            <a href="{{ route('admin.time.trainings.create') }}" class="admin-btn admin-btn--primary">Add training</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Filter sessions</h2>
            <span class="admin-muted">{{ $trainings->total() }} session(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.time.trainings.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Title, school or venue">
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
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All</option>
                        <option value="planned" @selected(request('status') === 'planned')>Planned</option>
                        <option value="in_progress" @selected(request('status') === 'in_progress')>In progress</option>
                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
                </div>
            </form>
            <div class="admin-filter-foot">
                <a href="{{ route('admin.time.trainings.index') }}" class="admin-card-link">Reset filters</a>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Sessions</h2>
            <span class="admin-muted">Most recent first</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Session</th>
                        <th>School</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Participants</th>
                        <th>Fully participated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trainings as $training)
                        <tr>
                            <td>
                                <a href="{{ route('admin.time.trainings.show', $training) }}" class="admin-row-link">{{ $training->title }}</a><br>
                                <span class="admin-muted">{{ $training->venue ?: 'Venue not set' }}</span>
                            </td>
                            <td>{{ $training->school?->name ?? '—' }}</td>
                            <td>{{ $training->typeLabel() }}</td>
                            <td>{{ $training->starts_at?->format('j M Y') ?? '—' }}</td>
                            <td><span class="time-tag {{ $training->status === 'completed' ? 'time-tag--matched' : '' }}">{{ $training->statusLabel() }}</span></td>
                            <td>{{ number_format($training->participants_count ?? 0) }}</td>
                            <td>{{ number_format($training->fully_participated_count ?? 0) }}</td>
                            <td>
                                <div class="admin-actions-cell">
                                    <a href="{{ route('admin.time.trainings.show', $training) }}" class="admin-btn admin-btn--outline admin-btn--small">View</a>
                                    <a href="{{ route('admin.time.trainings.edit', $training) }}" class="admin-btn admin-btn--outline admin-btn--small">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="admin-empty">No training sessions recorded. Add the first session.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination admin-card-body">{{ $trainings->links() }}</div>
    </section>
</div>
@endsection
