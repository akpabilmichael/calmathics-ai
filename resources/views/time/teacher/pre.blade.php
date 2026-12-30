@extends('layouts.time')

@section('title', 'Teacher Pre-Training Questionnaire')

@php
    $teacher = config('time.teacher');
    $models = config('time.calculator_models');
    $selectedModels = old('calculator_models', []);
@endphp

@section('content')
<div class="t-shell t-shell--narrow">
    <section class="t-hero">
        <span class="t-eyebrow">Teacher pre-training questionnaire</span>
        <h1>Before your TiME training</h1>
        <p>
            This questionnaire takes about 8–10 minutes. It helps CalMathics understand your current calculator
            use and familiarity so that the training can respond to your needs. On submission you will receive a
            unique participant code.
        </p>
        <div class="t-progress" aria-hidden="true"><span id="formProgress"></span></div>
    </section>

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

    <form method="POST" action="{{ route('time.teacher.pre.store') }}" data-time-form novalidate>
        @csrf

        <section class="t-card">
            <div class="t-card-head">
                <h2 class="t-card-title">Section A · Teacher information</h2>
                <p class="t-card-note">Your name is not required.</p>
            </div>
            <div class="t-card-body">
                <div class="t-field">
                    <label for="school_id">1. School name</label>
                    <select id="school_id" name="school_id" required class="@error('school_id') t-invalid @enderror">
                        <option value="">Select your school</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" @selected((string) old('school_id', $selectedSchoolId) === (string) $school->id)>
                                {{ $school->name }}@if($school->district) — {{ $school->district }}@endif
                            </option>
                        @endforeach
                    </select>
                    @error('school_id') <p class="t-error">{{ $message }}</p> @enderror
                    @if($schools->isEmpty())
                        <div class="t-alert t-alert--warning" style="margin-top: 10px; margin-bottom: 0;">
                            Pre-training assessment is not currently open for any school. Please contact the TiME facilitator.
                        </div>
                    @endif
                    <p class="t-help">If your school is not listed, ask the TiME facilitator to add it before you submit.</p>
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
                    @error('training_id') <p class="t-error">{{ $message }}</p> @enderror
                </div>

                <div class="t-field">
                    <span class="t-label">3. Sex</span>
                    <div class="t-options t-options--2">
                        @foreach($teacher['sex'] as $key => $label)
                            <label class="t-option">
                                <input type="radio" name="sex" value="{{ $key }}" @checked(old('sex') === $key) required>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('sex') <p class="t-error">{{ $message }}</p> @enderror
                </div>

                <div class="t-field">
                    <span class="t-label">4. Years of Mathematics teaching experience</span>
                    <div class="t-options t-options--2">
                        @foreach($teacher['experience_bands'] as $key => $label)
                            <label class="t-option">
                                <input type="radio" name="experience_band" value="{{ $key }}" @checked(old('experience_band') === $key) required>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('experience_band') <p class="t-error">{{ $message }}</p> @enderror
                </div>

                <div class="t-field">
                    <span class="t-label">5. Have you received any previous in-service training on scientific calculator use?</span>
                    <div class="t-options t-options--2">
                        <label class="t-option">
                            <input type="radio" name="previous_training" value="1" id="previousTrainingYes" @checked(old('previous_training') === '1') required>
                            <span>Yes</span>
                        </label>
                        <label class="t-option">
                            <input type="radio" name="previous_training" value="0" @checked(old('previous_training') === '0') required>
                            <span>No</span>
                        </label>
                    </div>
                    @error('previous_training') <p class="t-error">{{ $message }}</p> @enderror
                </div>

                <div class="t-field" id="previousTrainingDetails" style="display: none;">
                    <label for="previous_training_details">If yes, provide details</label>
                    <textarea id="previous_training_details" name="previous_training_details" maxlength="1000" placeholder="For example: Training by ABC organisation at  Opoku Ware SHS in 2025">{{ old('previous_training_details') }}</textarea>
                    @error('previous_training_details') <p class="t-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="t-card">
            <div class="t-card-head">
                <h2 class="t-card-title">Section B · Calculator usage</h2>
                <p class="t-card-note">Select all calculator models you use.</p>
            </div>
            <div class="t-card-body">
                <div class="t-field">
                    <span class="t-label">6. Which scientific calculator model(s) do you primarily use?</span>
                    <div class="t-options">
                        @foreach($models as $key => $label)
                            <label class="t-option">
                                <input type="checkbox" name="calculator_models[]" value="{{ $key }}" @checked(in_array($key, $selectedModels, true))>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('calculator_models') <p class="t-error">{{ $message }}</p> @enderror
                    @error('calculator_models.*') <p class="t-error">{{ $message }}</p> @enderror
                </div>

                <div class="t-field">
                    <span class="t-label">7. Roughly what percentage of your students have access to scientific calculators during Mathematics lessons?</span>
                    <div class="t-options t-options--2">
                        @foreach($teacher['access_bands'] as $key => $label)
                            <label class="t-option">
                                <input type="radio" name="student_access_band" value="{{ $key }}" @checked(old('student_access_band') === $key) required>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('student_access_band') <p class="t-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <section class="t-card">
            <div class="t-card-head">
                <h2 class="t-card-title">Section E · Calculator competency familiarity</h2>
                <p class="t-card-note">Please indicate your current level of understanding and familiarity with the following scientific calculator applications.</p>
            </div>
            <div class="t-card-body">
                <p class="t-help" style="margin-bottom: 10px;">
                    1 = Not familiar · 2 = Slightly familiar · 3 = Moderately familiar · 4 = Familiar · 5 = Very familiar
                </p>
                @include('time.partials.teacher-competencies')
            </div>
        </section>

        <section class="t-card">
            <div class="t-card-head">
                <h2 class="t-card-title">Section C · Perceptions and attitudes</h2>
            </div>
            <div class="t-card-body">
                <div class="t-field">
                    <span class="t-label">8. How much do you think students' mastery of scientific calculators can contribute to WASSCE Mathematics performance?</span>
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
                    <span class="t-label">9. Which section of WASSCE do you think scientific calculators are most useful for?</span>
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
                    <span class="t-label">10. Scientific calculator use makes students overly dependent on calculators and weakens their manual calculation skills.</span>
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
                    <span class="t-label">11. Scientific calculator use encourages cheating in Mathematics examinations.</span>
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
                <h2 class="t-card-title">Section D · CalMathics textbook awareness</h2>
            </div>
            <div class="t-card-body">
                <div class="t-field">
                    <span class="t-label">12. Which statement best describes your awareness of the CalMathics textbook?</span>
                    <div class="t-options">
                        @foreach($teacher['textbook_awareness'] as $key => $label)
                            <label class="t-option">
                                <input type="radio" name="textbook_awareness" value="{{ $key }}" @checked(old('textbook_awareness') === $key) required>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('textbook_awareness') <p class="t-error">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <div class="t-card" style="margin-top: 18px;">
            <div class="t-card-body">
                <div class="t-alert t-alert--info" style="margin-bottom: 14px;">
                    Your answers are not saved until you press submit. On the next screen you will receive a participant code to save or screenshot.
                </div>
                <button type="submit" class="t-btn t-btn--primary t-btn--block">Submit pre-training questionnaire</button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.querySelector('form[data-time-form]');
        var bar = document.getElementById('formProgress');
        var yes = document.getElementById('previousTrainingYes');
        var details = document.getElementById('previousTrainingDetails');
        var detailsInput = document.getElementById('previous_training_details');

        function toggleDetails() {
            if (!yes || !details) return;
            var show = yes.checked;
            details.style.display = show ? 'block' : 'none';
            if (detailsInput) detailsInput.required = show;
        }

        if (form && bar) {
            var names = [];
            form.querySelectorAll('[required]').forEach(function (el) {
                if (el.name && names.indexOf(el.name) === -1) names.push(el.name);
            });

            var update = function () {
                var done = 0;
                names.forEach(function (name) {
                    var els = form.querySelectorAll('[name="' + name.replace(/"/g, '\\"') + '"]');
                    if (!els.length) return;
                    var first = els[0];
                    if (first.type === 'radio' || first.type === 'checkbox') {
                        if (Array.prototype.some.call(els, function (el) { return el.checked; })) done++;
                    } else if (first.value && first.value.trim() !== '') {
                        done++;
                    }
                });
                bar.style.width = Math.round((done / Math.max(names.length, 1)) * 100) + '%';
            };

            form.addEventListener('input', update);
            form.addEventListener('change', update);
            update();
        }

        if (yes) {
            yes.addEventListener('change', toggleDetails);
            form.querySelectorAll('input[name="previous_training"]').forEach(function (el) {
                el.addEventListener('change', toggleDetails);
            });
            toggleDetails();
        }
    })();
</script>
@endpush
