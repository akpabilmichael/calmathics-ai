@php
    $teacherScale = config('time.teacher.familiarity_scale');
    $teacherCompetencies = config('time.teacher.competencies');
@endphp

<div class="t-likert" role="group" aria-label="Calculator competency familiarity">
    <div class="t-likert-head">
        <span>Competency area</span>
        @foreach($teacherScale as $value => $label)
            <span title="{{ $label }}">{{ $value }}</span>
        @endforeach
    </div>

    @foreach($teacherCompetencies as $number => $competency)
        <div class="t-likert-row">
            <div class="t-likert-label"><strong>{{ $number }}.</strong> {{ $competency['label'] }}</div>

            @foreach($teacherScale as $value => $label)
                <label class="t-likert-choice" title="{{ $label }}">
                    <input
                        type="radio"
                        name="{{ $competency['key'] }}"
                        value="{{ $value }}"
                        aria-label="{{ $label }} for area {{ $number }}"
                        @checked((int) old($competency['key']) === (int) $value)
                        required
                    >
                </label>
            @endforeach
        </div>
    @endforeach
</div>

<p class="t-help" style="margin-top: 8px;">
    1 = {{ $teacherScale[1] }} · 2 = {{ $teacherScale[2] }} · 3 = {{ $teacherScale[3] }} · 4 = {{ $teacherScale[4] }} · 5 = {{ $teacherScale[5] }}
</p>

@foreach($teacherCompetencies as $competency)
    @error($competency['key'])
        <p class="t-error">Please rate area {{ $loop->iteration }}.</p>
    @enderror
@endforeach
