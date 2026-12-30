@extends('layouts.admin')

@section('title', 'Peer Learning School Requests')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Schools</div>
            <h1 class="admin-title">School requests</h1>
            <p class="admin-subtitle">Review schools that students asked CalMathics to add. Approving creates or reuses a directory entry; it does not verify the student's affiliation.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.schools.index') }}" class="admin-btn admin-btn--outline">School directory</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Requests</h2>
            <span class="admin-muted">{{ $pendingCount }} pending &middot; {{ $requests->total() }} total</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.school-requests.index') }}" class="admin-filter-grid">
                <div class="admin-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="">All statuses</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="admin-btn admin-btn--primary">Apply filter</button>
                </div>
            </form>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">School request queue</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Proposed school</th>
                        <th>Region</th>
                        <th>Requested by</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $schoolRequest)
                        <tr>
                            <td>
                                <strong>{{ $schoolRequest->proposed_name }}</strong><br>
                                <span class="admin-muted">{{ $schoolRequest->district ?: 'No district' }}</span>
                            </td>
                            <td>{{ $schoolRequest->region?->name ?? '—' }}</td>
                            <td>
                                {{ $schoolRequest->user?->name ?? '—' }}<br>
                                <span class="admin-muted">&#64;{{ $schoolRequest->profile?->handle ?? 'no profile' }}</span>
                            </td>
                            <td>{{ $schoolRequest->created_at?->format('M j, Y') }}</td>
                            <td>
                                <span class="admin-badge admin-badge--{{ $schoolRequest->status->tone() === 'success' ? 'success' : ($schoolRequest->status->tone() === 'danger' ? 'danger' : 'warning') }}">{{ $schoolRequest->status->label() }}</span>
                                @if($schoolRequest->createdSchool)
                                    <br><span class="admin-muted">{{ $schoolRequest->createdSchool->name }}</span>
                                @endif
                            </td>
                            <td>
                                @if($schoolRequest->status === \App\Enums\Peer\SchoolRequestStatus::Pending)
                                    <form method="POST" action="{{ route('admin.peer.school-requests.review', $schoolRequest) }}" class="admin-inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <div class="admin-field">
                                            <label for="review_notes_{{ $schoolRequest->id }}">Note</label>
                                            <input type="text" id="review_notes_{{ $schoolRequest->id }}" name="review_notes" maxlength="1000" placeholder="Optional approval note">
                                        </div>
                                        <button type="submit" name="decision" value="approved" class="admin-btn admin-btn--gold admin-btn--small">Approve</button>
                                        <button type="submit" name="decision" value="rejected" class="admin-btn admin-btn--danger admin-btn--small">Reject</button>
                                    </form>
                                @else
                                    <span class="admin-muted">
                                        {{ $schoolRequest->reviewer?->name ?? 'Reviewed' }}
                                        @if($schoolRequest->reviewed_at)
                                            &middot; {{ $schoolRequest->reviewed_at->format('M j, Y') }}
                                        @endif
                                    </span>
                                    @if($schoolRequest->review_notes)
                                        <div class="admin-muted" style="margin-top:4px;">{{ $schoolRequest->review_notes }}</div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="admin-empty">No school requests found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $requests->links() }}</div>
        </div>
    </section>
</div>
@endsection
