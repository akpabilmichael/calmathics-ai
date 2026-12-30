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
                        name="{{ $prefix }}{{ $competency['key'] }}"
                        value="{{ $value }}"
                        aria-label="{{ $label }} for area {{ $number }}"
                        @checked((int) old($prefix.$competency['key'], $assessment?->{$competency['key']}) === (int) $value)
                    >
                </label>
            @endforeach
        </div>
    @endforeach
</div>
<p class="admin-muted" style="margin-top:8px;">1 = Not familiar · 2 = Slightly familiar · 3 = Moderately familiar · 4 = Familiar · 5 = Very familiar</p>
