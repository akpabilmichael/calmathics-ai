@extends('layouts.time')

@section('title', 'TiME Submission Received')

@php
    $postCompleted = $participant->post_completed_at !== null || session('post_submitted');
@endphp

@section('content')
<div class="t-shell t-shell--narrow">
    <section class="t-hero">
        <span class="t-eyebrow">Submission received</span>
        <h1>{{ $postCompleted ? 'Post-training questionnaire submitted' : 'Pre-training questionnaire submitted' }}</h1>
        <p>
            @if($postCompleted)
                Thank you. Your post-training responses have been recorded. You do not need to keep your participant
                code any longer — its purpose has been served.
            @else
                Thank you. Your responses have been recorded. Keep the participant code below — you will need it for
                the post-training questionnaire.
            @endif
        </p>
    </section>

    @if(session('pre_submitted'))
        <div class="t-alert t-alert--success">
            Your pre-training questionnaire was submitted successfully.
        </div>
    @endif

    @if($postCompleted)
        <div class="t-alert t-alert--success">
            Your post-training questionnaire was submitted successfully.
            @if($participant->isMatched())
                Your pre-training and post-training responses are now matched.
            @endif
        </div>
    @endif

    <section class="t-card">
        <div class="t-card-head">
            <h2 class="t-card-title">{{ $postCompleted ? 'Submission complete' : 'Your participant code' }}</h2>
            <p class="t-card-note">
                {{ $postCompleted ? 'You may close this page.' : 'Save this code or take a screenshot now.' }}
            </p>
        </div>
        <div class="t-card-body">
            @if(! $postCompleted)
                <div class="t-code">
                    <strong id="participantCode">{{ $participant->participant_code }}</strong>
                    <button type="button" class="t-btn t-btn--outline t-btn--small" id="copyCode">Copy code</button>
                    <p class="t-code-note">Write it down, save a screenshot, or download the confirmation slip below.</p>
                </div>
            @endif

            <div class="t-meta" style="margin-top: {{ $postCompleted ? '0' : '18px' }};">
                <div><small>School</small><span>{{ $participant->school?->name ?? '—' }}</span></div>
                <div><small>District / region</small><span>{{ $participant->school?->locationLabel() ?: '—' }}</span></div>
                <div><small>Training session</small><span>{{ $participant->training?->title ?? '—' }}</span></div>
                <div><small>Match status</small><span>{{ $participant->matchLabel() }}</span></div>
                <div><small>Pre-training submitted</small><span>{{ $participant->pre_completed_at?->format('j M Y, g:ia') ?? '—' }}</span></div>
                <div><small>Post-training submitted</small><span>{{ $participant->post_completed_at?->format('j M Y, g:ia') ?? 'Not yet' }}</span></div>
            </div>

            @if(! $postCompleted)
                <div style="display: flex; flex-wrap: wrap; gap: 9px; margin-top: 18px;">
                    <a href="{{ route('time.teacher.slip.pdf', $participant) }}" class="t-btn t-btn--gold">Download confirmation slip (PDF)</a>
                    <a href="{{ route('time.teacher.slip', $participant) }}" class="t-btn t-btn--outline">Print confirmation slip</a>
                    <a href="{{ route('time.teacher.post', $participant) }}" class="t-btn t-btn--primary">Continue to post-training questionnaire</a>
                </div>

                <div class="t-alert t-alert--info" style="margin-top: 18px; margin-bottom: 0;">
                    A code is the only way to match your pre-training and post-training responses. If you lose it, you
                    can still complete the post-training questionnaire as an unmatched response, but your answers
                    cannot be paired.
                </div>
            @endif
        </div>
    </section>

    <div style="text-align: center; margin-top: 18px;">
        <a href="{{ route('time.landing') }}" class="t-btn t-btn--outline">Back to assessment home</a>
    </div>
</div>
@endsection

@if(! $postCompleted)
    @push('scripts')
    <script>
        (function () {
            var button = document.getElementById('copyCode');
            var code = document.getElementById('participantCode');

            if (button && code && navigator.clipboard) {
                button.addEventListener('click', function () {
                    navigator.clipboard.writeText(code.textContent.trim()).then(function () {
                        button.textContent = 'Copied';
                        setTimeout(function () { button.textContent = 'Copy code'; }, 2000);
                    });
                });
            }
        })();
    </script>
    @endpush
@endif
