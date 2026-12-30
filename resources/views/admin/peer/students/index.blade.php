@extends('layouts.admin')

@section('title', 'Peer Learning Students')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Students</div>
            <h1 class="admin-title">Students and mentors</h1>
            <p class="admin-subtitle">Review participation, mentor status, recognition and reports. Restrictions and suspensions are audited and cancel future sessions.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.rewards.index') }}" class="admin-btn admin-btn--outline">Rewards</a>
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Participation profiles</h2>
            <span class="admin-muted">{{ $profiles->total() }} profile(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.students.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Name, handle or account name">
                </div>
                <div class="admin-field">
                    <label for="status">Participation</label>
                    <select id="status" name="status">
                        <option value="">All statuses</option>
                        @foreach(\App\Enums\Peer\ParticipationStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filters</button>
                </div>
            </form>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Profiles</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>School</th>
                        <th>Region</th>
                        <th>Mentor status</th>
                        <th>Participation</th>
                        <th>Recognition</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($profiles as $profile)
                        <tr>
                            <td>
                                <strong>{{ $profile->display_name }}</strong><br>
                                <span class="admin-muted">&#64;{{ $profile->handle }} &middot; {{ $profile->user?->name }}</span>
                            </td>
                            <td>{{ $profile->school?->name ?? 'Not linked' }}</td>
                            <td>{{ $profile->region?->name ?? '—' }}</td>
                            <td><span class="admin-badge admin-badge--{{ $profile->mentor_status->tone() === 'success' ? 'success' : ($profile->mentor_status->tone() === 'danger' ? 'danger' : 'neutral') }}">{{ $profile->mentor_status->label() }}</span></td>
                            <td><span class="admin-badge admin-badge--{{ $profile->participation_status->tone() === 'success' ? 'success' : ($profile->participation_status->tone() === 'danger' ? 'danger' : 'warning') }}">{{ $profile->participation_status->label() }}</span></td>
                            <td>{{ $profile->peer_badge_awards_count }} badge(s) &middot; {{ $profile->peer_certificates_count }} certificate(s)</td>
                            <td>{{ $profile->created_at?->format('M j, Y') }}</td>
                            <td><a href="{{ route('admin.peer.students.show', $profile) }}" class="admin-row-link">Review</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-empty">No Peer Learning profiles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $profiles->links() }}</div>
        </div>
    </section>
</div>
@endsection
