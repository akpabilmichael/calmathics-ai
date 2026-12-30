@extends('layouts.admin')

@section('title', 'TiME Schools')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME programme</div>
            <h1 class="admin-title">Schools</h1>
            <p class="admin-subtitle">Schools participating in TiME. School names, districts and regions are shared with the main CalMathics school directory.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
            <a href="{{ route('admin.time.schools.create') }}" class="admin-btn admin-btn--primary">Add school</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Filter schools</h2>
            <span class="admin-muted">{{ $profiles->total() }} school(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.time.schools.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="School name or district">
                </div>
                <div class="admin-field">
                    <label for="region">Region</label>
                    <select id="region" name="region">
                        <option value="">All regions</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}" @selected((string) request('region') === (string) $region->id)>{{ $region->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="paused" @selected(request('status') === 'paused')>Paused</option>
                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
                </div>
            </form>
            <div class="admin-filter-foot">
                <a href="{{ route('admin.time.schools.index') }}" class="admin-card-link">Reset filters</a>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">TiME schools</h2>
            <span class="admin-muted">Ordered by most recently added</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>School</th>
                        <th>Region</th>
                        <th>Coordinator</th>
                        <th>Status</th>
                        <th>Assessments</th>
                        <th>Sessions</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($profiles as $profile)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:9px;">
                                    @if($profile->logoUrl())
                                        <img src="{{ $profile->logoUrl() }}" alt="" style="width:34px;height:34px;object-fit:contain;border:1px solid var(--line);border-radius:7px;background:#fff;flex-shrink:0;">
                                    @endif
                                    <div>
                                        <strong>{{ $profile->school?->name ?? '—' }}</strong><br>
                                        <span class="admin-muted">{{ $profile->school?->district ?: 'No district recorded' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $profile->school?->region?->name ?? '—' }}</td>
                            <td>
                                {{ $profile->coordinator_name ?: '—' }}
                                @if($profile->coordinator_phone)
                                    <br><span class="admin-muted">{{ $profile->coordinator_phone }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="time-tag {{ $profile->status === 'active' ? 'time-tag--matched' : '' }}">{{ $profile->statusLabel() }}</span>
                            </td>
                            <td>
                                <div style="display:flex;flex-wrap:wrap;gap:5px;align-items:center;">
                                    <span class="time-tag {{ $profile->pre_assessment_open ? 'time-tag--open' : 'time-tag--closed' }}">Pre {{ $profile->pre_assessment_open ? 'open' : 'closed' }}</span>
                                    <span class="time-tag {{ $profile->post_assessment_open ? 'time-tag--open' : 'time-tag--closed' }}">Post {{ $profile->post_assessment_open ? 'open' : 'closed' }}</span>
                                </div>
                                <div class="admin-actions-cell" style="margin-top:5px;">
                                    <form method="POST" action="{{ route('admin.time.schools.assessment', $profile) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="assessment" value="pre">
                                        <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">{{ $profile->pre_assessment_open ? 'Close pre' : 'Open pre' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.time.schools.assessment', $profile) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="assessment" value="post">
                                        <button type="submit" class="admin-btn admin-btn--outline admin-btn--small">{{ $profile->post_assessment_open ? 'Close post' : 'Open post' }}</button>
                                    </form>
                                </div>
                            </td>
                            <td>{{ number_format($profile->trainings_count ?? 0) }}</td>
                            <td>
                                <div class="admin-actions-cell">
                                    <a href="{{ route('admin.time.schools.edit', $profile) }}" class="admin-btn admin-btn--outline admin-btn--small">Edit</a>
                                    <a href="{{ route('admin.time.trainings.create', ['school' => $profile->school_id]) }}" class="admin-btn admin-btn--outline admin-btn--small">Add session</a>
                                    <form method="POST" action="{{ route('admin.time.schools.destroy', $profile) }}" onsubmit="return confirm('Remove this school from the TiME programme? Historical assessment records will remain.');" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn admin-btn--danger admin-btn--small">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="admin-empty">No TiME schools yet. Add a school to begin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-pagination admin-card-body">{{ $profiles->links() }}</div>
    </section>
</div>
@endsection
