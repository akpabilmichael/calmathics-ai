@extends('layouts.time')

@section('title', $school->name.' · TiME Assessment')

@push('styles')
<style>
    .t-status-pill {
        display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px;
        border-radius: 999px; font-size: 10px; font-weight: 800; letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .t-status-pill::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
    .t-status-pill--open { background: var(--success-bg); border: 1px solid var(--success-line); color: var(--success); }
    .t-status-pill--closed { background: var(--danger-bg); border: 1px solid var(--danger-line); color: var(--danger); }
    .t-school-choice { border: 1px solid var(--line); border-radius: 12px; padding: 16px; background: #FBFCFE; }
    .t-school-choice + .t-school-choice { margin-top: 12px; }
    .t-school-choice-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 8px; }
    .t-school-choice h2 { font-size: 16px; }
</style>
@endpush

@section('content')
<div class="t-shell t-shell--narrow">
    <section class="t-hero">
        <span class="t-eyebrow">TiME assessment</span>
        <h1>{{ $school->name }}</h1>
        <p>{{ $school->locationLabel() ?: 'Location not recorded' }} · Select an assessment below.</p>
    </section>

    <section class="t-card">
        <div class="t-card-head">
            <h2 class="t-card-title">Available assessments</h2>
            <p class="t-card-note">Assessments are opened and closed by the TiME programme team.</p>
        </div>
        <div class="t-card-body">
            <div class="t-school-choice">
                <div class="t-school-choice-head">
                    <h2>Pre-training questionnaire</h2>
                    <span class="t-status-pill {{ $profile->pre_assessment_open ? 't-status-pill--open' : 't-status-pill--closed' }}">
                        {{ $profile->pre_assessment_open ? 'Open' : 'Closed' }}
                    </span>
                </div>

                @if($profile->pre_assessment_open)
                    <p class="t-help" style="margin-bottom: 12px;">Complete this before your TiME training session.</p>
                    <a href="{{ route('time.teacher.pre', ['school' => $school->id]) }}" class="t-btn t-btn--primary t-btn--block">Start pre-training questionnaire</a>
                @else
                    <div class="t-alert t-alert--warning" style="margin-bottom: 0;">
                        The pre-training assessment is not currently open for this school. If you believe it should be
                        open, contact the TiME facilitator or programme coordinator.
                    </div>
                @endif
            </div>

            <div class="t-school-choice">
                <div class="t-school-choice-head">
                    <h2>Post-training questionnaire</h2>
                    <span class="t-status-pill {{ $profile->post_assessment_open ? 't-status-pill--open' : 't-status-pill--closed' }}">
                        {{ $profile->post_assessment_open ? 'Open' : 'Closed' }}
                    </span>
                </div>

                @if($profile->post_assessment_open)
                    <p class="t-help" style="margin-bottom: 12px;">Complete this after your TiME training session using your participant code.</p>
                    <a href="{{ route('time.teacher.post.lookup', ['school' => $school->id]) }}" class="t-btn t-btn--gold t-btn--block">Start post-training questionnaire</a>
                @else
                    <div class="t-alert t-alert--warning" style="margin-bottom: 0;">
                        This usually means the training has not yet taken place, or the post-training assessment has
                        not been opened for your school. If you believe it should be open, contact the TiME facilitator
                        or programme coordinator.
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div style="text-align: center; margin-top: 18px;">
        <a href="{{ route('time.landing') }}" class="t-btn t-btn--outline">Back to school list</a>
    </div>
</div>
@endsection
