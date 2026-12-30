@extends('layouts.time')

@section('title', 'Teacher Post-Training Questionnaire')

@php
    $teacher = config('time.teacher');
@endphp

@section('content')
<div class="t-shell t-shell--narrow">
    <section class="t-hero">
        <span class="t-eyebrow">Teacher post-training questionnaire</span>
        <h1>After your TiME training</h1>
        <p>
            {{ $participant->school?->name ?? 'School not recorded' }}
            · Participant code <strong style="color: var(--gold-bright);">{{ $participant->participant_code }}</strong>
        </p>
        <p>
            @if($participant->preAssessment)
                Your post-training responses will be matched with your pre-training questionnaire.
            @else
                This is an unmatched post-training response. It will be included in post-training totals but cannot be paired with a pre-training questionnaire.
            @endif
        </p>
    </section>

    @if(session('status'))
        <div class="t-alert t-alert--success">{{ session('status') }}</div>
    @endif

    @if(session('unmatched_notice'))
        <div class="t-alert t-alert--warning">
            You are continuing without a pre-training code. Your responses will be marked as an unmatched post-training response.
        </div>
    @endif

    @if($alreadySubmitted)
        <section class="t-card">
            <div class="t-card-body">
                <div class="t-alert t-alert--success">
                    This post-training questionnaire has already been submitted. Thank you.
                </div>
                <p style="color: var(--muted); font-size: 13px;">Your participant code is <strong>{{ $participant->participant_code }}</strong>. Keep it for your records.</p>
                <div style="display: flex; flex-wrap: wrap; gap: 9px; margin-top: 14px;">
                    <a href="{{ route('time.teacher.confirmation', $participant) }}" class="t-btn t-btn--primary">View confirmation</a>
                    <a href="{{ route('time.landing') }}" class="t-btn t-btn--outline">Back to assessment home</a>
                </div>
            </div>
        </section>
    @else
        @if($errors->any())
            <div class="t-alert t-alert--danger">
                <strong>An important question has not been answered.</strong>
                <ul style="margin: 8px 0 0; padding-left: 18px; font-weight: 500; line-height: 1.65;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <div style="margin-top: 8px; font-weight: 500;">Please complete the highlighted field(s) below.</div>
            </div>
        @endif

        <form method="POST" action="{{ route('time.teacher.post.store', $participant) }}" data-time-form novalidate>
            @csrf

            <section class="t-card">
                <div class="t-card-head">
                    <h2 class="t-card-title">Perceptions and attitudes</h2>
                    <p class="t-card-note">These repeat the key pre-training questions so that responses can be compared.</p>
                </div>
                <div class="t-card-body">
                    <div class="t-field">
                        <span class="t-label">How much do you think students' mastery of scientific calculators can contribute to WASSCE Mathematics performance?</span>
                        <div class="t-options t-options--2">
                            @foreach($teacher['access_bands'] as $key => $label)
                                <label class="t-option">
                                    <input type="radio" name="wassce_contribution_band" value="{{ $key }}" @checked(old('wassce_contribution_band') === $key) required>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('wassce_contribution_band') <p class="t-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="t-field">
                        <span class="t-label">Which section of WASSCE do you think scientific calculators are most useful for?</span>
                        <div class="t-options t-options--3">
                            @foreach($teacher['wassce_sections'] as $key => $label)
                                <label class="t-option">
                                    <input type="radio" name="wassce_section" value="{{ $key }}" @checked(old('wassce_section') === $key) required>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('wassce_section') <p class="t-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="t-field">
                        <span class="t-label">Scientific calculator use makes students overly dependent on calculators and weakens their manual calculation skills.</span>
                        <div class="t-options t-options--5">
                            @foreach($teacher['agreement_scale'] as $value => $label)
                                <label class="t-option">
                                    <input type="radio" name="dependence_attitude" value="{{ $value }}" @checked((int) old('dependence_attitude') === (int) $value) required>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('dependence_attitude') <p class="t-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="t-field">
                        <span class="t-label">Scientific calculator use encourages cheating in Mathematics examinations.</span>
                        <div class="t-options t-options--5">
                            @foreach($teacher['agreement_scale'] as $value => $label)
                                <label class="t-option">
                                    <input type="radio" name="cheating_attitude" value="{{ $value }}" @checked((int) old('cheating_attitude') === (int) $value) required>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('cheating_attitude') <p class="t-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <section class="t-card">
                <div class="t-card-head">
                    <h2 class="t-card-title">Calculator competency familiarity</h2>
                    <p class="t-card-note">Please indicate your current level of understanding and familiarity.</p>
                </div>
                <div class="t-card-body">
                    @include('time.partials.teacher-competencies')
                </div>
            </section>

            <section class="t-card">
                <div class="t-card-head">
                    <h2 class="t-card-title">Training evaluation</h2>
                </div>
                <div class="t-card-body">
                    <div class="t-field">
                        <span class="t-label">1. How relevant was the training to your Mathematics teaching?</span>
                        <div class="t-options t-options--5">
                            @foreach($teacher['training_relevance_scale'] as $value => $label)
                                <label class="t-option">
                                    <input type="radio" name="training_relevance" value="{{ $value }}" @checked((int) old('training_relevance') === (int) $value) required>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('training_relevance') <p class="t-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="t-field">
                        <span class="t-label">2. How useful were the practical demonstrations?</span>
                        <div class="t-options t-options--5">
                            @foreach($teacher['training_practical_scale'] as $value => $label)
                                <label class="t-option">
                                    <input type="radio" name="training_practical" value="{{ $value }}" @checked((int) old('training_practical') === (int) $value) required>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('training_practical') <p class="t-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="t-field">
                        <label for="training_useful_apps">3. Which calculator applications did you find most useful? <span style="color: var(--muted); font-weight: 500;">(optional)</span></label>
                        <textarea id="training_useful_apps" name="training_useful_apps" maxlength="2000">{{ old('training_useful_apps') }}</textarea>
                        @error('training_useful_apps') <p class="t-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="t-field">
                        <label for="training_support">4. What additional support would you require? <span style="color: var(--muted); font-weight: 500;">(optional)</span></label>
                        <textarea id="training_support" name="training_support" maxlength="2000">{{ old('training_support') }}</textarea>
                        @error('training_support') <p class="t-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <div class="t-card" style="margin-top: 18px;">
                <div class="t-card-body">
                    <div class="t-alert t-alert--info" style="margin-bottom: 14px;">
                        Your answers are not saved until you press submit.
                    </div>
                    <button type="submit" class="t-btn t-btn--gold t-btn--block">Submit post-training questionnaire</button>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection
