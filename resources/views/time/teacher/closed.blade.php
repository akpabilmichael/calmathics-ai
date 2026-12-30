@extends('layouts.time')

@section('title', $title)

@section('content')
<div class="t-shell t-shell--narrow">
    <section class="t-hero">
        <span class="t-eyebrow">TiME assessment</span>
        <h1>{{ $title }}</h1>
        <p>
            @if($schoolName)
                {{ $schoolName }} · 
            @endif
            This questionnaire is not currently open. Assessments are opened and closed by the TiME programme team.
        </p>
    </section>

    <section class="t-card">
        <div class="t-card-body">
            @if(($phase ?? 'post') === 'post')
                <div class="t-alert t-alert--warning">
                    This usually means the training has not yet taken place, or the post-training assessment has not
                    been opened for your school.
                </div>
            @else
                <div class="t-alert t-alert--warning">
                    The pre-training assessment has not been opened for your school yet.
                </div>
            @endif

            <p style="color: var(--muted); font-size: 13px; line-height: 1.7;">
                If you believe this assessment should be open, contact the TiME facilitator or programme coordinator.
                If you have already submitted a questionnaire, you can still return to your confirmation page using
                the participant code on your slip.
            </p>
            <div style="display: flex; flex-wrap: wrap; gap: 9px; margin-top: 14px;">
                <a href="{{ route('time.landing') }}" class="t-btn t-btn--outline">Back to assessment home</a>
                <a href="{{ route('time.teacher.post.lookup') }}" class="t-btn t-btn--outline">Check post-training status</a>
            </div>
        </div>
    </section>
</div>
@endsection
