@extends('layouts.time')

@section('title', 'Teacher Post-Training Questionnaire')

@section('content')
<div class="t-shell t-shell--narrow">
    <section class="t-hero">
        <span class="t-eyebrow">Teacher post-training questionnaire</span>
        <h1>After your TiME training</h1>
        <p>
            Enter the participant code from your confirmation slip so that your post-training responses can be
            matched with your pre-training responses. If you no longer have the code, you can still continue as an
            unmatched response.
        </p>
    </section>

    @if($errors->any())
        <div class="t-alert t-alert--danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="t-card">
        <div class="t-card-head">
            <h2 class="t-card-title">Find your questionnaire</h2>
            <p class="t-card-note">Your code starts with the first three letters of your school, for example OPO-26-0007-K4M2.</p>
        </div>
        <div class="t-card-body">
            @if($schools->isEmpty())
                <div class="t-alert t-alert--warning">
                    Post-training assessment is not currently open for any school. Please contact the TiME facilitator.
                </div>
            @endif

            <form method="POST" action="{{ route('time.teacher.post.find') }}">
                @csrf

                <div class="t-field">
                    <label for="participant_code">Participant code</label>
                    <input type="text" id="participant_code" name="participant_code" value="{{ old('participant_code') }}" placeholder="OPO-26-0000-XXXX" autocomplete="off" required style="text-transform: uppercase;">
                    @error('participant_code') <p class="t-error">{{ $message }}</p> @enderror
                </div>

                <div class="t-field">
                    <label for="school_id">School</label>
                    <select id="school_id" name="school_id" required>
                        <option value="">Select your school</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" @selected((string) old('school_id', $selectedSchoolId) === (string) $school->id)>
                                {{ $school->name }}@if($school->district) — {{ $school->district }}@endif
                            </option>
                        @endforeach
                    </select>
                    @error('school_id') <p class="t-error">{{ $message }}</p> @enderror
                    <p class="t-help">If your school is not listed, ask the TiME facilitator to add it before you continue.</p>
                </div>

                <div class="t-field">
                    <label for="training_id">Training session <span style="color: var(--muted); font-weight: 500;">(optional)</span></label>
                    <select id="training_id" name="training_id">
                        <option value="">Not sure / not listed</option>
                        @foreach($trainings as $session)
                            <option value="{{ $session->id }}" @selected((string) old('training_id', $selectedTrainingId) === (string) $session->id)>
                                {{ $session->title }} — {{ $session->school?->name }}@if($session->starts_at) ({{ $session->starts_at->format('j M Y') }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="t-btn t-btn--primary t-btn--block">Find my post-training questionnaire</button>
            </form>
        </div>
    </section>

    <section class="t-card" style="margin-top: 18px;">
        <div class="t-card-body">
            <details>
                <summary style="cursor: pointer; font-weight: 700; color: var(--blue-600);">I no longer have my participant code</summary>
                <p class="t-help" style="margin-top: 10px;">
                    First try to recover the code created from this device. If that is not possible, you can continue
                    as an unmatched post-training response. Your answers will be included in post-training totals but
                    cannot be paired with a pre-training questionnaire.
                </p>

                <form method="POST" action="{{ route('time.teacher.post.recover') }}" style="margin-top: 14px;">
                    @csrf
                    <div class="t-field">
                        <label for="recover_school_id">Recover my code from this device · School</label>
                        <select id="recover_school_id" name="school_id" required>
                            <option value="">Select your school</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" @selected((string) old('school_id', $selectedSchoolId) === (string) $school->id)>{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="t-btn t-btn--outline t-btn--block">Recover my participant code</button>
                    <p class="t-help" style="margin-top: 6px;">This works when exactly one participant code was created from this device for the school.</p>
                </form>

                <form method="POST" action="{{ route('time.teacher.post.unmatched') }}" style="margin-top: 14px;">
                    @csrf
                    <div class="t-field">
                        <label for="unmatched_school_id">School</label>
                        <select id="unmatched_school_id" name="school_id" required>
                            <option value="">Select your school</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" @selected((string) old('school_id', $selectedSchoolId) === (string) $school->id)>{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="t-field">
                        <label for="unmatched_training_id">Training session <span style="color: var(--muted); font-weight: 500;">(optional)</span></label>
                        <select id="unmatched_training_id" name="training_id">
                            <option value="">Not sure / not listed</option>
                            @foreach($trainings as $session)
                                <option value="{{ $session->id }}" @selected((string) old('training_id', $selectedTrainingId) === (string) $session->id)>{{ $session->title }} — {{ $session->school?->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="t-btn t-btn--outline t-btn--block">Continue without a code</button>
                </form>
            </details>
        </div>
    </section>
</div>
@endsection
