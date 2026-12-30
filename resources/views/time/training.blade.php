@extends('layouts.time')

@section('title', $training->title)

@php
    $profile = $training->school?->timeProfile;
    $preOpen = (bool) ($profile?->pre_assessment_open);
    $postOpen = (bool) ($profile?->post_assessment_open);
@endphp

@section('content')
<div class="t-shell t-shell--narrow">
    <section class="t-hero">
        <span class="t-eyebrow">TiME training session</span>
        <h1>{{ $training->title }}</h1>
        <p>
            {{ $training->school?->name ?? 'School not recorded' }}
            @if($training->school?->locationLabel())
                · {{ $training->school->locationLabel() }}
            @endif
            @if($training->starts_at)
                · {{ $training->starts_at->format('j F Y, g:ia') }}
            @endif
        </p>
    </section>

    <div class="t-grid-2">
        <section class="t-card">
            <div class="t-card-head">
                <h2 class="t-card-title">Pre-training questionnaire</h2>
                <p class="t-card-note">{{ $training->typeLabel() }}</p>
            </div>
            <div class="t-card-body">
                <p style="color: var(--muted); font-size: 13px;">Complete this before the session. You will receive a participant code on submission.</p>
                <div style="margin-top: 14px;">
                    @if($preOpen)
                        <a href="{{ route('time.teacher.pre', ['training' => $training->public_token]) }}" class="t-btn t-btn--primary t-btn--block">Start pre-training questionnaire</a>
                    @else
                        <div class="t-alert t-alert--warning" style="margin-bottom: 0;">Pre-training assessment is not currently open for this school.</div>
                    @endif
                </div>
            </div>
        </section>

        <section class="t-card">
            <div class="t-card-head">
                <h2 class="t-card-title">Post-training questionnaire</h2>
                <p class="t-card-note">Use the participant code from your confirmation slip.</p>
            </div>
            <div class="t-card-body">
                <p style="color: var(--muted); font-size: 13px;">Complete this after the session so your responses can be matched.</p>
                <div style="margin-top: 14px;">
                    @if($postOpen)
                        <a href="{{ route('time.teacher.post.lookup', ['training' => $training->public_token]) }}" class="t-btn t-btn--gold t-btn--block">Start post-training questionnaire</a>
                    @else
                        <div class="t-alert t-alert--warning" style="margin-bottom: 0;">Post-training assessment is not currently open for this school.</div>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <section class="t-card" style="margin-top: 18px;">
        <div class="t-card-body">
            <div class="t-meta">
                <div><small>School</small><span>{{ $training->school?->name ?? '—' }}</span></div>
                <div><small>District / region</small><span>{{ $training->school?->locationLabel() ?: '—' }}</span></div>
                <div><small>Facilitator</small><span>{{ $training->facilitator ?: '—' }}</span></div>
                <div><small>Venue</small><span>{{ $training->venue ?: '—' }}</span></div>
            </div>
        </div>
    </section>
</div>
@endsection
