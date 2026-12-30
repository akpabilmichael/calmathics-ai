@extends('layouts.admin')

@section('title', 'Peer Mentor Applications')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Mentors</div>
            <h1 class="admin-title">Mentor applications</h1>
            <p class="admin-subtitle">Review motivation, school status and per-subject assessments before approving a student as a mentor.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.dashboard') }}" class="admin-btn admin-btn--outline">Back to dashboard</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Applications</h2>
            <span class="admin-muted">{{ $pendingCount }} open &middot; {{ $applications->total() }} total</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.applications.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="search">Search applicant</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Name or phone">
                </div>
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All statuses</option>
                        @foreach(\App\Enums\Peer\MentorApplicationStatus::cases() as $status)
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
            <h2 class="admin-card-title">Application queue</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>School</th>
                        <th>Subjects requested</th>
                        <th>School status</th>
                        <th>Application</th>
                        <th>Submitted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $application)
                        <tr>
                            <td>
                                <strong>{{ $application->profile?->display_name ?? $application->user?->name }}</strong><br>
                                <span class="admin-muted">&#64;{{ $application->profile?->handle ?? '—' }} &middot; {{ $application->user?->name }}</span>
                            </td>
                            <td>{{ $application->profile?->school?->name ?? 'Not linked' }}</td>
                            <td>{{ $application->subjects->pluck('subject.name')->filter()->implode(', ') ?: '—' }}</td>
                            <td>
                                @if($application->profile?->school_verification_status)
                                    <span class="admin-badge admin-badge--{{ $application->profile->school_verification_status->tone() === 'success' ? 'success' : ($application->profile->school_verification_status->tone() === 'danger' ? 'danger' : 'warning') }}">{{ $application->profile->school_verification_status->label() }}</span>
                                @else
                                    <span class="admin-muted">—</span>
                                @endif
                            </td>
                            <td><span class="admin-badge admin-badge--{{ $application->status->tone() === 'success' ? 'success' : ($application->status->tone() === 'danger' ? 'danger' : ($application->status->tone() === 'warning' ? 'warning' : 'neutral')) }}">{{ $application->status->label() }}</span></td>
                            <td>{{ $application->submitted_at?->format('M j, Y') ?? $application->created_at?->format('M j, Y') }}</td>
                            <td><a href="{{ route('admin.peer.applications.show', $application) }}" class="admin-row-link">Review</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-empty">No mentor applications found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $applications->links() }}</div>
        </div>
    </section>
</div>
@endsection
