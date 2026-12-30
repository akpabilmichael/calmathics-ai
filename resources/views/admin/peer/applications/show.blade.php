@extends('layouts.admin')

@section('title', 'Review Mentor Application')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Peer Learning &middot; Mentor application</div>
            <h1 class="admin-title">{{ $application->profile?->display_name ?? $application->user?->name }}</h1>
            <p class="admin-subtitle">Application #{{ $application->id }} &middot; attempt {{ $application->attempts }} &middot; submitted {{ $application->submitted_at?->format('M j, Y g:i A') ?? '—' }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.peer.applications.index') }}" class="admin-btn admin-btn--outline">Back to applications</a>
        </div>
    </div>

    @include('admin.peer.partials.nav')

    <div class="admin-two-col">
        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Applicant</h2>
                <span class="admin-badge admin-badge--{{ $application->status->tone() === 'success' ? 'success' : ($application->status->tone() === 'danger' ? 'danger' : 'warning') }}">{{ $application->status->label() }}</span>
            </div>
            <div class="admin-card-body">
                <div class="admin-detail-grid">
                    <div class="admin-detail">
                        <div class="admin-detail-label">CalMathics name</div>
                        <div class="admin-detail-value">{{ $application->user?->name ?? '—' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Display name</div>
                        <div class="admin-detail-value">{{ $application->profile?->display_name ?? '—' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Handle</div>
                        <div class="admin-detail-value">&#64;{{ $application->profile?->handle ?? '—' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">School</div>
                        <div class="admin-detail-value">{{ $application->profile?->school?->name ?? 'Not linked' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Region</div>
                        <div class="admin-detail-value">{{ $application->profile?->region?->name ?? '—' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">SHS level / programme</div>
                        <div class="admin-detail-value">{{ $application->profile?->shs_level?->label() ?? '—' }} &middot; {{ $application->profile?->programme?->name ?? '—' }}</div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">School verification</div>
                        <div class="admin-detail-value">
                            <span class="admin-badge admin-badge--{{ $application->profile?->school_verification_status?->tone() === 'success' ? 'success' : 'warning' }}">{{ $application->profile?->school_verification_status?->label() ?? '—' }}</span>
                        </div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Reviewer</div>
                        <div class="admin-detail-value">{{ $application->reviewer?->name ?? 'Not reviewed' }}</div>
                    </div>
                </div>

                @if($application->profile?->school_verification_status && ! $application->profile->school_verification_status->isVerified())
                    <div class="admin-note admin-note--gold" style="margin-top:16px;">
                        This student's school is not verified. Approving a subject requires ticking the override box unless the school is verified first.
                    </div>
                @endif
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Motivation and strengths</h2>
            </div>
            <div class="admin-card-body">
                <div class="admin-mini-title">Motivation</div>
                <p class="admin-muted" style="white-space:pre-line;font-size:13px;line-height:1.7;">{{ $application->motivation ?: 'Not provided' }}</p>
                <div class="admin-mini-title" style="margin-top:16px;">Academic strengths</div>
                <p class="admin-muted" style="white-space:pre-line;font-size:13px;line-height:1.7;">{{ $application->academic_strengths ?: 'Not provided' }}</p>
                @if($application->experience)
                    <div class="admin-mini-title" style="margin-top:16px;">Experience</div>
                    <p class="admin-muted" style="white-space:pre-line;font-size:13px;line-height:1.7;">{{ $application->experience }}</p>
                @endif
                @if($application->decision_notes)
                    <div class="admin-note" style="margin-top:16px;"><strong>Decision notes:</strong> {{ $application->decision_notes }}</div>
                @endif
            </div>
        </section>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Subject decisions</h2>
            <span class="admin-muted">{{ $application->subjects->count() }} subject(s)</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Score</th>
                        <th>Method</th>
                        <th>Notes</th>
                        <th>Decision</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($application->subjects as $applicationSubject)
                        <tr>
                            <td><strong>{{ $applicationSubject->subject?->name ?? 'Subject' }}</strong></td>
                            <td><span class="admin-badge admin-badge--{{ $applicationSubject->status->tone() === 'success' ? 'success' : ($applicationSubject->status->tone() === 'danger' ? 'danger' : 'warning') }}">{{ $applicationSubject->status->label() }}</span></td>
                            <td>{{ $applicationSubject->score !== null ? number_format((float) $applicationSubject->score, 0).'%' : '—' }}</td>
                            <td>{{ $applicationSubject->method ? ucfirst(str_replace('_', ' ', $applicationSubject->method)) : '—' }}</td>
                            <td class="admin-muted">{{ $applicationSubject->notes ?? '—' }}</td>
                            <td>
                                @if(! in_array($applicationSubject->status, [\App\Enums\Peer\MentorApplicationSubjectStatus::Approved, \App\Enums\Peer\MentorApplicationSubjectStatus::Rejected], true))
                                    <form method="POST" action="{{ route('admin.peer.applications.subjects.review', [$application, $applicationSubject]) }}" class="admin-inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <div class="admin-field" style="max-width:90px;">
                                            <label for="score_{{ $applicationSubject->id }}">Score</label>
                                            <input type="number" id="score_{{ $applicationSubject->id }}" name="score" min="0" max="100" step="0.01" value="{{ old('score', $applicationSubject->score) }}">
                                        </div>
                                        <div class="admin-field">
                                            <label for="notes_{{ $applicationSubject->id }}">Notes</label>
                                            <input type="text" id="notes_{{ $applicationSubject->id }}" name="notes" maxlength="2000" placeholder="Assessment note">
                                        </div>
                                        @if($application->profile?->school_verification_status && ! $application->profile->school_verification_status->isVerified())
                                            <label class="admin-check" style="padding-top:0;">
                                                <input type="checkbox" name="override_school_verification" value="1">
                                                Override school check
                                            </label>
                                        @endif
                                        <button type="submit" name="decision" value="approved" class="admin-btn admin-btn--gold admin-btn--small">Approve</button>
                                        <button type="submit" name="decision" value="rejected" class="admin-btn admin-btn--danger admin-btn--small">Reject</button>
                                    </form>
                                @else
                                    <span class="admin-muted">
                                        {{ $applicationSubject->assessor?->name ?? 'CalMathics' }}
                                        @if($applicationSubject->assessed_at)
                                            &middot; {{ $applicationSubject->assessed_at->format('M j, Y') }}
                                        @endif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="admin-card-body">
            <p class="admin-muted">Approving a subject makes it visible in mentor discovery immediately. Rejecting every subject rejects the application. A verified school is normally required; use the override only with a recorded reason in the notes.</p>
        </div>
    </section>
</div>
@endsection
