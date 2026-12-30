@extends('layouts.admin')

@section('title', 'Peer Learning Schools')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning</div>
            <h1 class="admin-title">School directory</h1>
            <p class="admin-subtitle">Manage the Senior High Schools students can select during onboarding. School directory verification is separate from a student's affiliation verification.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
            <a href="{{ route('admin.peer.schools.create') }}" class="admin-btn admin-btn--primary">Add school</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Filter schools</h2>
            <span class="admin-muted">{{ $schools->total() }} school(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.schools.index') }}" class="admin-filter-grid">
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
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        <option value="verified" @selected(request('status') === 'verified')>Directory verified</option>
                        <option value="unverified" @selected(request('status') === 'unverified')>Directory unverified</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
                </div>
            </form>
            <div class="admin-filter-foot">
                <a href="{{ route('admin.peer.schools.index') }}" class="admin-card-link">Reset filters</a>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Schools</h2>
            <span class="admin-muted">Ordered by name</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>School</th>
                        <th>Region</th>
                        <th>Type</th>
                        <th>Students</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schools as $school)
                        <tr>
                            <td>
                                <strong>{{ $school->name }}</strong><br>
                                <span class="admin-muted">{{ $school->district ?: 'No district recorded' }}</span>
                            </td>
                            <td>{{ $school->region?->name ?? '—' }}</td>
                            <td>
                                {{ \App\Enums\Peer\SchoolOwnership::tryFrom((string) $school->ownership)?->label() ?? '—' }}
                                @if($school->gender)
                                    <br><span class="admin-muted">{{ \App\Enums\Peer\SchoolGender::tryFrom($school->gender)?->label() ?? $school->gender }}</span>
                                @endif
                            </td>
                            <td>{{ number_format($school->peer_profiles_count) }}</td>
                            <td>
                                @if($school->is_active)
                                    <span class="admin-badge admin-badge--success">Active</span>
                                @else
                                    <span class="admin-badge admin-badge--neutral">Inactive</span>
                                @endif
                                @if($school->is_verified)
                                    <span class="admin-badge admin-badge--info">Directory verified</span>
                                @else
                                    <span class="admin-badge admin-badge--warning">Directory unverified</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions-cell">
                                    <a href="{{ route('admin.peer.schools.edit', $school) }}" class="admin-btn admin-btn--outline admin-btn--small">Edit</a>
                                    <form method="POST" action="{{ route('admin.peer.schools.verify', $school) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="admin-btn {{ $school->is_verified ? 'admin-btn--danger' : 'admin-btn--gold' }} admin-btn--small">
                                            {{ $school->is_verified ? 'Remove verification' : 'Verify directory' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="admin-empty">No schools found. Add a school or import a CSV list.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $schools->links() }}</div>
        </div>
    </section>
</div>
@endsection
