@extends('layouts.admin')

@section('title', 'TiME Session')

@section('content')
<div class="admin-page">
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">TiME training session</div>
            <h1 class="admin-title">{{ $training->title }}</h1>
            <p class="admin-subtitle">{{ $training->school?->name ?? '—' }} · {{ $training->school?->locationLabel() ?: 'No location recorded' }}</p>
        </div>
        <div class="admin-actions">
            <a href="{{ route('admin.time.trainings.index') }}" class="admin-btn admin-btn--outline">Back to sessions</a>
            <a href="{{ route('admin.time.trainings.edit', $training) }}" class="admin-btn admin-btn--primary">Edit session</a>
        </div>
    </div>

    @include('admin.time.partials.nav')

    @if(session('status'))
        <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
    @endif

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-label">Participants</div>
            <div class="admin-stat-value admin-stat-value--blue">{{ number_format($training->participants->count()) }}</div>
            <div class="admin-stat-note">Teacher records linked to this session</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Pre-training</div>
            <div class="admin-stat-value">{{ number_format($preCount) }}</div>
            <div class="admin-stat-note">Questionnaires submitted</div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-label">Post-training</div>
            <div class="admin-stat-value">{{ number_format($postCount) }}</div>
            <div class="admin-stat-note">Questionnaires submitted</div>
        </div>
        <div class="admin-stat admin-stat--gold">
            <div class="admin-stat-label">Matched pairs</div>
            <div class="admin-stat-value admin-stat-value--gold">{{ number_format($matchedCount) }}</div>
            <div class="admin-stat-note">Pre and post by code</div>
        </div>
    </div>

    <div class="admin-two-col">
        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head"><h2 class="admin-card-title">Session information</h2></div>
            <div class="admin-card-body">
                <div class="admin-detail-grid">
                    <div class="admin-detail"><div class="admin-detail-label">Type</div><div class="admin-detail-value">{{ $training->typeLabel() }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Status</div><div class="admin-detail-value">{{ $training->statusLabel() }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Starts</div><div class="admin-detail-value">{{ $training->starts_at?->format('j M Y, g:ia') ?? '—' }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Ends</div><div class="admin-detail-value">{{ $training->ends_at?->format('j M Y, g:ia') ?? '—' }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Venue</div><div class="admin-detail-value">{{ $training->venue ?: '—' }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Facilitator</div><div class="admin-detail-value">{{ $training->facilitator ?: '—' }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Teachers expected</div><div class="admin-detail-value">{{ number_format($training->teachers_expected) }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Teachers who fully participated</div><div class="admin-detail-value">{{ number_format($fullyParticipated) }}</div></div>
                    <div class="admin-detail"><div class="admin-detail-label">Student sample target</div><div class="admin-detail-value">{{ number_format($training->students_target) }}</div></div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Pre-training assessment</div>
                        <div class="admin-detail-value">
                            <span class="time-tag {{ $training->school?->timeProfile?->pre_assessment_open ? 'time-tag--open' : 'time-tag--closed' }}">
                                {{ $training->school?->timeProfile?->pre_assessment_open ? 'Open' : 'Closed' }}
                            </span>
                        </div>
                    </div>
                    <div class="admin-detail">
                        <div class="admin-detail-label">Post-training assessment</div>
                        <div class="admin-detail-value">
                            <span class="time-tag {{ $training->school?->timeProfile?->post_assessment_open ? 'time-tag--open' : 'time-tag--closed' }}">
                                {{ $training->school?->timeProfile?->post_assessment_open ? 'Open' : 'Closed' }}
                            </span>
                        </div>
                    </div>
                    <div class="admin-detail"><div class="admin-detail-label">Created</div><div class="admin-detail-value">{{ $training->created_at?->format('j M Y') }}</div></div>
                </div>

                @if($training->notes)
                    <div class="time-note" style="margin-top:14px;">{{ $training->notes }}</div>
                @endif
            </div>
        </section>

        <section class="admin-card" style="margin-top:0;">
            <div class="admin-card-head">
                <h2 class="admin-card-title">Public teacher link</h2>
                <span class="time-tag time-tag--matched">Share with teachers</span>
            </div>
            <div class="admin-card-body">
                <p class="admin-muted" style="margin-bottom:8px;">This link opens the session page with the pre-training and post-training questionnaires.</p>
                <div class="time-code" style="flex-direction:column;align-items:flex-start;">
                    <small>Session link</small>
                    <strong id="publicLink" style="font-size:13px;letter-spacing:0;">{{ $training->publicUrl() }}</strong>
                    <button type="button" class="admin-btn admin-btn--outline admin-btn--small" id="copyPublicLink">Copy link</button>
                </div>

                <div class="admin-actions" style="margin-top:14px;">
                    <a href="{{ $training->publicUrl() }}" target="_blank" rel="noopener" class="admin-btn admin-btn--primary">Open session page</a>
                    <a href="{{ route('time.teacher.pre', ['training' => $training->public_token]) }}" target="_blank" rel="noopener" class="admin-btn admin-btn--outline">Pre-training form</a>
                    <a href="{{ route('time.teacher.post.lookup', ['training' => $training->public_token]) }}" target="_blank" rel="noopener" class="admin-btn admin-btn--outline">Post-training form</a>
                </div>

                <div class="time-note" style="margin-top:14px;">
                    Teachers do not need a CalMathics account. Their participant code is generated when the pre-training questionnaire is submitted.
                </div>
            </div>
        </section>
    </div>

    <section class="admin-card">
        <div class="admin-card-head">
            <h2 class="admin-card-title">Participants</h2>
            <a href="{{ route('admin.time.teachers.index', ['training' => $training->id]) }}" class="admin-card-link">Open teacher assessments</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Participant code</th>
                        <th>Sex</th>
                        <th>Experience</th>
                        <th>Pre</th>
                        <th>Post</th>
                        <th>Match</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($training->participants as $participant)
                        <tr>
                            <td><strong>{{ $participant->participant_code }}</strong></td>
                            <td>{{ config('time.teacher.sex')[$participant->sex] ?? '—' }}</td>
                            <td>{{ config('time.teacher.experience_bands')[$participant->experience_band] ?? '—' }}</td>
                            <td>{{ $participant->pre_completed_at?->format('j M Y') ?? '—' }}</td>
                            <td>{{ $participant->post_completed_at?->format('j M Y') ?? '—' }}</td>
                            <td>
                                <span class="time-tag {{ $participant->match_status === 'matched' ? 'time-tag--matched' : ($participant->match_status === 'unmatched_post' ? 'time-tag--post' : 'time-tag--pre') }}">
                                    {{ $participant->matchLabel() }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.time.teachers.show', $participant) }}" class="admin-btn admin-btn--outline admin-btn--small">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="admin-empty">No teacher responses linked to this session yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var button = document.getElementById('copyPublicLink');
        var link = document.getElementById('publicLink');

        if (button && link && navigator.clipboard) {
            button.addEventListener('click', function () {
                navigator.clipboard.writeText(link.textContent.trim()).then(function () {
                    button.textContent = 'Copied';
                    setTimeout(function () { button.textContent = 'Copy link'; }, 2000);
                });
            });
        }
    })();
</script>
@endpush
