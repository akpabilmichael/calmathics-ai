@extends('layouts.time')

@section('title', 'TiME Assessment Portal')

@section('content')
<div class="t-shell t-shell--narrow">
    <section class="t-hero">
        <span class="t-eyebrow">CalMathics TiME</span>
        <h1>Teacher assessment portal</h1>
        <p>
            TiME — Technology-Integrated Mathematics Education — helps Senior High School mathematics teachers
            use the scientific calculator confidently for WASSCE. Select your school to see whether the pre-training
            or post-training assessment is open.
        </p>
    </section>

    @if(session('status'))
        <div class="t-alert t-alert--info">{{ session('status') }}</div>
    @endif

    <section class="t-card">
        <div class="t-card-head">
            <h2 class="t-card-title">Select your school</h2>
            <p class="t-card-note">Registered TiME schools, in alphabetical order.</p>
        </div>
        <div class="t-card-body">
            @if($schools->isEmpty())
                <div class="t-alert t-alert--warning" style="margin-bottom: 0;">
                    No TiME schools are registered yet. Please contact the TiME facilitator or programme coordinator.
                </div>
            @else
                <form method="GET" action="{{ route('time.school.select') }}">
                    <div class="t-field">
                        <label for="school">School</label>
                        <select id="school" name="school" required>
                            <option value="">Choose your school</option>
                            @foreach($schools as $profile)
                                <option value="{{ $profile->school_id }}">{{ $profile->school?->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="t-btn t-btn--primary t-btn--block">Continue to assessment</button>
                </form>
            @endif
        </div>
    </section>

    <section class="t-card" style="margin-top: 18px;">
        <div class="t-card-body">
            <h2 class="t-card-title">What happens next?</h2>
            <ul class="t-list">
                <li>Select your school to see the assessment options that are currently open.</li>
                <li>Complete the pre-training questionnaire before the training session.</li>
                <li>Complete the post-training questionnaire after the training session.</li>
                <li>If an assessment is closed, contact the TiME facilitator or programme coordinator.</li>
            </ul>
        </div>
    </section>
</div>
@endsection
