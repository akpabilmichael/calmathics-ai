@extends('layouts.admin')

@section('title', 'Peer Learning Student')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Student profile</div>
            <h1 class="admin-title">{{ $profile->display_name }}</h1>
            <p class="admin-subtitle">&#64;{{ $profile->handle }} &middot; {{ $profile->user?->name }} &middot; joined {{ $profile->created_at?->format('M j, Y') }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.students.index') }}" class="admin-btn admin-btn--outline">Back to students</a>
            <a href="{{ route('admin.peer.rewards.index') }}" class="admin-btn admin-btn--outline">Rewards</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Profile</h2>
                <span class="admin-badge admin-badge--{{ $profile->participation_status->tone() === 'success' ? 'success' : ($profile->participation_status->tone() === 'danger' ? 'danger' : 'warning') }}">{{ $profile->participation_status->label() }}</span>
            </div>
            <div class="admin-card-body">
                <div class="admin-detail-grid">
                    <div class="admin-detail"><div class="admin-detail-label">School</div><div class="admin-detail-value">{{ $profile->school?->name ?? 'Not linked' }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Region</div><div class="admin-detail-value">{{ $profile->region?->name ?? '—' }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Level / programme</div><div class="admin-detail-value">{{ $profile->shs_level?->label() ?? '—' }} &middot; {{ $profile->programme?->name ?? '—' }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">School verification</div><div class="admin-detail-value">{{ $profile->school_verification_status->label() }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Mentor status</div><div class="admin-detail-value">{{ $profile->mentor_status->label() }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Points</div><div class="admin-detail-value">{{ number_format($profile->points_balance) }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Sessions completed</div><div class="admin-detail-value">{{ $profile->sessions_completed }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Rating</div><div class="admin-detail-value">{{ $profile->rating_count > 0 ? number_format((float) $profile->rating_avg, 1).' / 5' : 'No ratings' }}</div></div>
                </div>

                @if($profile->mentorSubjects->isNotEmpty())
                    <div class="admin-mini-title" style="margin-top:16px;">Approved mentor subjects</div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        @foreach($profile->mentorSubjects->where('status', \App\Enums\Peer\MentorSubjectStatus::Approved) as $mentorSubject)
                            <span class="admin-badge admin-badge--info">{{ $mentorSubject->subject?->name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Moderate participation</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.peer.students.status', $profile) }}">
                    @csrf
                    @method('PATCH')
                    <div class="admin-field">
                        <label for="decision">Decision</label>
                        <select id="decision" name="decision" required>
                            <option value="restrict">Restrict participation</option>
                            <option value="suspend">Suspend participation</option>
                            <option value="reinstate">Reinstate participation</option>
                        </select>
                    </div>
                    <div class="admin-field" style="margin-top:10px;">
                        <label for="status_reason">Reason</label>
                        <input type="text" id="status_reason" name="reason" maxlength="1000" required placeholder="Required for audit and student notification">
                    </div>
                    <div class="admin-actions-row">
                        <button type="submit" class="admin-btn admin-btn--danger">Apply status</button>
                    </div>
                </form>

                <div style="border-top:1px solid var(--line);margin:18px 0;"></div>

                <h3 class="admin-card-title" style="font-size:14px;">Adjust points</h3>
                <form method="POST" action="{{ route('admin.peer.students.points.adjust', $profile) }}" class="admin-form-row" style="margin-top:10px;">
                    @csrf
                    <div class="admin-field" style="max-width:130px;">
                        <label for="points">Points</label>
                        <input type="number" id="points" name="points" min="-1000" max="1000" required placeholder="+/-">
                    </div>
                    <div class="admin-field">
                        <label for="points_reason">Reason</label>
                        <input type="text" id="points_reason" name="reason" maxlength="500" required>
                    </div>
                    <button type="submit" class="admin-btn admin-btn--primary">Adjust</button>
                </form>
            </div>
        </section>
    </div>

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head"><h2 class="admin-card-title">Recognition</h2></div>
            <div class="admin-card-body">
                <div class="admin-mini-title">Badges</div>
                @forelse($profile->peerBadgeAwards as $award)
                    <span class="admin-badge admin-badge--warning">{{ $award->badge?->name }}</span>
                @empty
                    <span class="admin-muted">No badges awarded.</span>
                @endforelse

                <div class="admin-mini-title" style="margin-top:16px;">Certificates</div>
                @forelse($profile->peerCertificates as $certificate)
                    <div class="admin-muted" style="margin-top:5px;">
                        {{ $certificate->title }} &middot; {{ $certificate->certificate_number }} &middot; {{ $certificate->status?->label() }}
                    </div>
                @empty
                    <span class="admin-muted">No certificates issued.</span>
                @endforelse

                <div class="admin-mini-title" style="margin-top:16px;">Learning goals</div>
                @forelse($profile->peerLearningGoals as $goal)
                    <div class="admin-muted" style="margin-top:5px;">{{ $goal->title }} &middot; {{ $goal->current_value }}/{{ $goal->target_value }} &middot; {{ $goal->status?->label() }}</div>
                @empty
                    <span class="admin-muted">No learning goals.</span>
                @endforelse
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head"><h2 class="admin-card-title">Reports and audit</h2></div>
            <div class="admin-card-body">
                <div class="admin-mini-title">Recent reports against this student</div>
                @forelse($reportsAgainst as $report)
                    <div class="admin-muted" style="margin-top:5px;">{{ $report->category?->label() }} &middot; {{ $report->status?->label() }} &middot; {{ $report->created_at?->format('M j, Y') }}</div>
                @empty
                    <span class="admin-muted">No reports.</span>
                @endforelse

                <div class="admin-mini-title" style="margin-top:16px;">Recent admin actions</div>
                @forelse($auditLogs as $log)
                    <div class="admin-muted" style="margin-top:5px;">{{ $log->description }} &middot; {{ $log->created_at?->format('M j, Y g:i A') }}</div>
                @empty
                    <span class="admin-muted">No audit records for this profile.</span>
                @endforelse
            </div>
        </section>
    </div>

    <section class="admin-card">
        <div class="admin-card-head"><h2 class="admin-card-title">Recent point transactions</h2></div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Reason</th><th>Points</th><th>Awarded by</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($pointTransactions as $transaction)
                        <tr>
                            <td>{{ $transaction->reason }}</td>
                            <td><strong>{{ $transaction->points > 0 ? '+' : '' }}{{ $transaction->points }}</strong></td>
                            <td>{{ $transaction->awardedBy?->name ?? 'System' }}</td>
                            <td>{{ $transaction->created_at?->format('M j, Y g:i A') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="admin-empty">No point transactions.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
