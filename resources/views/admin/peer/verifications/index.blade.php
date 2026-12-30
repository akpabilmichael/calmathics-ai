@extends('layouts.admin')

@section('title', 'Peer Learning School Verifications')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Safeguarding</div>
            <h1 class="admin-title">School verification queue</h1>
            <p class="admin-subtitle">Review the private school documents students upload. Evidence is served only to authorised administrators.</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.schools.index') }}" class="admin-btn admin-btn--outline">School directory</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Verification submissions</h2>
            <span class="admin-muted">{{ $pendingCount }} pending &middot; {{ $verifications->total() }} total</span>
        </div>
        <div class="admin-card-body">
            <form method="GET" action="{{ route('admin.peer.verifications.index') }}" class="admin-filter-grid">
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
            <h2 class="admin-card-title">Documents</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>School</th>
                        <th>Document</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($verifications as $verification)
                        <tr>
                            <td>
                                <strong>{{ $verification->profile?->display_name ?? $verification->user?->name }}</strong><br>
                                <span class="admin-muted">&#64;{{ $verification->profile?->handle ?? '—' }} &middot; {{ $verification->user?->name }}</span>
                            </td>
                            <td>{{ $verification->school?->name ?? '—' }}</td>
                            <td>
                                @if($verification->evidence_path)
                                    <a href="{{ route('admin.peer.verifications.evidence', $verification) }}" target="_blank" rel="noopener" class="admin-row-link">Open evidence</a><br>
                                    <span class="admin-muted">{{ $verification->original_filename ?: 'Uploaded document' }}</span>
                                @else
                                    <span class="admin-muted">No document</span>
                                @endif
                            </td>
                            <td>{{ $verification->created_at?->format('M j, Y') }}</td>
                            <td>
                                <span class="admin-badge admin-badge--{{ $verification->status->tone() === 'success' ? 'success' : ($verification->status->tone() === 'danger' ? 'danger' : 'warning') }}">{{ $verification->status->label() }}</span>
                                @if($verification->review_notes)
                                    <div class="admin-muted" style="margin-top:4px;">{{ $verification->review_notes }}</div>
                                @endif
                            </td>
                            <td>
                                @if($verification->status === \App\Enums\Peer\VerificationStatus::Pending)
                                    <form method="POST" action="{{ route('admin.peer.verifications.review', $verification) }}" class="admin-inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <div class="admin-field">
                                            <label for="review_notes_{{ $verification->id }}">Note</label>
                                            <input type="text" id="review_notes_{{ $verification->id }}" name="review_notes" maxlength="1000" placeholder="Reason if rejecting">
                                        </div>
                                        <button type="submit" name="decision" value="approved" class="admin-btn admin-btn--gold admin-btn--small">Approve</button>
                                        <button type="submit" name="decision" value="rejected" class="admin-btn admin-btn--danger admin-btn--small">Reject</button>
                                    </form>
                                @else
                                    <span class="admin-muted">
                                        {{ $verification->reviewer?->name ?? 'Reviewed' }}
                                        @if($verification->reviewed_at)
                                            &middot; {{ $verification->reviewed_at->format('M j, Y') }}
                                        @endif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="admin-empty">No verification submissions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <div class="admin-pagination">{{ $verifications->links() }}</div>
        </div>
    </section>
</div>
@endsection
