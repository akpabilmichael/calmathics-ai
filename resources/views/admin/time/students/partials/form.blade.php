@php
    $record = $assessment ?? null;
@endphp

<section class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Student and sample information</h2>
        <span class="admin-muted">No student name is recorded.</span>
    </div>
    <div class="admin-card-body">
        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
            <div class="admin-field">
                <label for="school_id">School</label>
                <select id="school_id" name="school_id" required>
                    <option value="">Select school</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->id }}" @selected((string) old('school_id', $record?->school_id) === (string) $school->id)>{{ $school->name }}</option>
                    @endforeach
                </select>
                @error('school_id') <p class="t-error">{{ $message }}</p> @enderror
            </div>
            <div class="admin-field">
                <label for="academic_programme_id">Programme of study</label>
                <select id="academic_programme_id" name="academic_programme_id">
                    <option value="">Not recorded</option>
                    @foreach($programmes as $programme)
                        <option value="{{ $programme->id }}" @selected((string) old('academic_programme_id', $record?->academic_programme_id) === (string) $programme->id)>{{ $programme->name }}</option>
                    @endforeach
                </select>
                @error('academic_programme_id') <p class="t-error">{{ $message }}</p> @enderror
            </div>
            <div class="admin-field">
                <label for="level">SHS level</label>
                <select id="level" name="level" required>
                    <option value="">Select level</option>
                    @foreach($levels as $key => $label)
                        <option value="{{ $key }}" @selected(old('level', $record?->level) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('level') <p class="t-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
            <div class="admin-field">
                <label for="sex">Sex</label>
                <select id="sex" name="sex" required>
                    <option value="">Select sex</option>
                    @foreach($sexes as $key => $label)
                        <option value="{{ $key }}" @selected(old('sex', $record?->sex) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('sex') <p class="t-error">{{ $message }}</p> @enderror
            </div>
            <div class="admin-field">
                <label for="assessment_date">Assessment date</label>
                <input type="date" id="assessment_date" name="assessment_date" value="{{ old('assessment_date', $record?->assessment_date?->toDateString() ?? now()->toDateString()) }}" required>
                @error('assessment_date') <p class="t-error">{{ $message }}</p> @enderror
            </div>
            <div class="admin-field">
                <label for="batch_id">Sample batch <span style="color:var(--muted);font-weight:500;">(optional)</span></label>
                <select id="batch_id" name="batch_id">
                    <option value="">No batch</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}" @selected((string) old('batch_id', $record?->batch_id ?? ($selectedBatchId ?? '')) === (string) $batch->id)>
                            {{ $batch->school?->name }} — {{ $batch->programme?->name ?? 'No programme' }} — {{ $levels[$batch->level] ?? $batch->level }} — {{ $batch->assessment_date?->format('j M Y') }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</section>

<section class="admin-card">
    <div class="admin-card-head"><h2 class="admin-card-title">Calculator experience</h2></div>
    <div class="admin-card-body">
        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
            <div class="admin-field">
                <label for="started_level">Level at which the student began using the calculator seriously</label>
                <select id="started_level" name="started_level">
                    <option value="">Not recorded</option>
                    @foreach($startedLevels as $key => $label)
                        <option value="{{ $key }}" @selected(old('started_level', $record?->started_level) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="admin-field">
                <label for="still_using_shs1_calculator">Still using the calculator purchased in SHS 1?</label>
                <select id="still_using_shs1_calculator" name="still_using_shs1_calculator">
                    <option value="">Not recorded</option>
                    <option value="1" @selected((string) old('still_using_shs1_calculator', $record?->still_using_shs1_calculator === null ? '' : (int) $record->still_using_shs1_calculator) === '1')>Yes</option>
                    <option value="0" @selected((string) old('still_using_shs1_calculator', $record?->still_using_shs1_calculator === null ? '' : (int) $record->still_using_shs1_calculator) === '0')>No</option>
                </select>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
            <div class="admin-field">
                <label for="calculator_fate">If not, what happened to the calculator?</label>
                <select id="calculator_fate" name="calculator_fate">
                    <option value="">Not recorded</option>
                    @foreach($fates as $key => $label)
                        <option value="{{ $key }}" @selected(old('calculator_fate', $record?->calculator_fate) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="admin-field">
                <label for="wassce_section">WASSCE section that benefits most from calculator use</label>
                <select id="wassce_section" name="wassce_section">
                    <option value="">Not recorded</option>
                    @foreach($sections as $key => $label)
                        <option value="{{ $key }}" @selected(old('wassce_section', $record?->wassce_section) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
            <div class="admin-field">
                <label for="current_calculator_model">Current calculator model</label>
                <select id="current_calculator_model" name="current_calculator_model">
                    <option value="">Not recorded</option>
                    @foreach($models as $key => $label)
                        <option value="{{ $key }}" @selected(old('current_calculator_model', $record?->current_calculator_model) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="admin-field">
                <label for="wassce_calculator_model">Calculator intended for WASSCE</label>
                <select id="wassce_calculator_model" name="wassce_calculator_model">
                    <option value="">Not recorded</option>
                    @foreach($models as $key => $label)
                        <option value="{{ $key }}" @selected(old('wassce_calculator_model', $record?->wassce_calculator_model) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</section>

<section class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Reported confidence across the twenty-five competency areas</h2>
        <span class="admin-muted">1 = Not confident · 5 = Very confident</span>
    </div>
    <div class="admin-card-body">
        <div class="time-likert">
            <div class="time-likert-row time-likert-head">
                <span>Competency area</span>
                @foreach($scale as $value => $label)
                    <span title="{{ $label }}">{{ $value }}</span>
                @endforeach
            </div>

            @foreach($competencies as $number => $competency)
                <div class="time-likert-row">
                    <div><strong>{{ $number }}.</strong> {{ $competency['label'] }}</div>
                    @foreach($scale as $value => $label)
                        <label class="time-likert-choice" title="{{ $label }}">
                            <input
                                type="radio"
                                name="{{ $competency['key'] }}"
                                value="{{ $value }}"
                                aria-label="{{ $label }} for area {{ $number }}"
                                @checked((int) old($competency['key'], $record?->{$competency['key']}) === (int) $value)
                            >
                        </label>
                    @endforeach
                </div>
            @endforeach
        </div>

        @foreach($competencies as $competency)
            @error($competency['key'])
                <p class="t-error">Area {{ $loop->iteration }} must be between 1 and 5.</p>
            @enderror
        @endforeach

        <div class="time-note" style="margin-top:14px;">
            Leave an item blank if the paper form was not answered. Missing responses are reported separately and are not imputed.
        </div>
    </div>
</section>
