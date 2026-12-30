@extends('layouts.admin')

@section('title', 'Peer Learning Mentors')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Mentors</div>
            <h1 class="admin-title">Approved mentors</h1>
            <p class="admin-subtitle">Monitor mentor status, subject approvals, mentee load and completed sessions. Suspending or revoking a mentor also cancels future sessions.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.applications.index') }}" class="admin-btn admin-btn--outline">Mentor applications</a>
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Mentor directory</h2>
            <span class="admin-muted">{{ $mentors->total() }} mentor(s)</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.mentors.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search mentor</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Name, handle or school">
                </div>
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All mentor statuses</option>
                        @foreach([\App\Enums\Peer\MentorStatus::Approved, \App\Enums\Peer\MentorStatus::Suspended, \App\Enums\Peer\MentorStatus::Revoked] as $status)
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
            <h2 class="admin-card-title">Mentors</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mentor</th>
                        <th>School</th>
                        <th>Subjects</th>
                        <th>Active mentees</th>
                        <th>Completed sessions</th>
                        <th>Rating</th>
                        <th>Status</th>
                        <th>Moderate</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mentors as $mentor)
                        <tr>
                            <td>
                                <strong>{{ $mentor->display_name }}</strong><br>
                                <span class="admin-muted">&#64;{{ $mentor->handle }} &middot; {{ $mentor->user?->name }}</span>
                            </td>
                            <td>{{ $mentor->school?->name ?? 'Not linked' }}<br><span class="admin-muted">{{ $mentor->region?->name ?? '—' }}</span></td>
                            <td>{{ $mentor->mentorSubjects->where('status', \App\Enums\Peer\MentorSubjectStatus::Approved)->pluck('subject.name')->filter()->implode(', ') ?: '—' }}</td>
                            <td>{{ $mentor->active_mentees_count }} / {{ $mentor->max_mentees }}</td>
                            <td>{{ $mentor->completed_sessions_count }}</td>
                            <td>
                                @if($mentor->rating_count > 0)
                                    {{ number_format((float) $mentor->rating_avg, 1) }} / 5<br>
                                    <span class="admin-muted">{{ $mentor->rating_count }} rating(s)</span>
                                @else
                                    <span class="admin-muted">New mentor</span>
                                @endif
                            </td>
                            <td>
                                <span class="admin-badge admin-badge--{{ $mentor->mentor_status->tone() === 'success' ? 'success' : ($mentor->mentor_status->tone() === 'danger' ? 'danger' : 'warning') }}">{{ $mentor->mentor_status->label() }}</span>
                                @if(! $mentor->is_accepting_requests)
                                    <br><span class="admin-muted">Requests paused</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.peer.mentors.status', $mentor) }}" class="admin-inline-form">
                                    @csrf
                                    @method('PATCH')
                                    <div class="admin-field" style="max-width:150px;">
                                        <label for="decision_{{ $mentor->id }}">Decision</label>
                                        <select id="decision_{{ $mentor->id }}" name="decision" required>
                                            @if($mentor->mentor_status === \App\Enums\Peer\MentorStatus::Approved)
                                                <option value="suspend">Suspend</option>
                                                <option value="revoke">Revoke</option>
                                            @else
                                                <option value="reinstate">Reinstate</option>
                                                <option value="revoke">Revoke</option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="admin-field">
                                        <label for="reason_{{ $mentor->id }}">Reason</label>
                                        <input type="text" id="reason_{{ $mentor->id }}" name="reason" maxlength="1000" required placeholder="Reason for audit">
                                    </div>
                                    <button type="submit" class="admin-btn admin-btn--danger admin-btn--small">Update</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-empty">No mentors found. Approve a mentor application to add one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $mentors->links() }}</div>
        </div>
    </section>
</div>
@endsection
