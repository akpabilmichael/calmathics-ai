@php
    $selectedPartners = old('partner_ids', $report->partner_ids ?? []);
    if (! is_array($selectedPartners)) {
        $selectedPartners = [];
    }
@endphp

<section class="admin-card">
    <div class="admin-card-head"><h2 class="admin-card-title">Report settings</h2></div>
    <div class="admin-card-body">
        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
            <div class="admin-field">
                <label for="type">Report type</label>
                <select id="type" name="type" required>
                    <option value="school" @selected(old('type', $report->type) === 'school')>Individual school report</option>
                    <option value="programme" @selected(old('type', $report->type) === 'programme')>Overall TiME programme report</option>
                </select>
                @error('type') <p class="t-error">{{ $message }}</p> @enderror
            </div>
            <div class="admin-field">
                <label for="school_id">School <span style="color:var(--muted);font-weight:500;">(required for a school report)</span></label>
                <select id="school_id" name="school_id">
                    <option value="">Select school</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->id }}" @selected((string) old('school_id', $report->school_id) === (string) $school->id)>{{ $school->name }}</option>
                    @endforeach
                </select>
                @error('school_id') <p class="t-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="admin-field">
            <label for="title">Report title <span style="color:var(--muted);font-weight:500;">(optional)</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $report->title) }}" placeholder="Leave blank to use the default title">
            @error('title') <p class="t-error">{{ $message }}</p> @enderror
        </div>

        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
            <div class="admin-field">
                <label for="period_start">Assessment period start</label>
                <input type="date" id="period_start" name="period_start" value="{{ old('period_start', $report->period_start?->toDateString() ?? ($periodStart ?? null)) }}">
            </div>
            <div class="admin-field">
                <label for="period_end">Assessment period end</label>
                <input type="date" id="period_end" name="period_end" value="{{ old('period_end', $report->period_end?->toDateString() ?? ($periodEnd ?? null)) }}">
                @error('period_end') <p class="t-error">{{ $message }}</p> @enderror
            </div>
        </div>

        @php
            $basis = old(
                'report_basis',
                $report->include_teachers && $report->include_students
                    ? 'both'
                    : ($report->include_teachers ? 'teachers' : ($report->include_students ? 'students' : 'both'))
            );
        @endphp

        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
            <div class="admin-field">
                <label for="report_basis">Report basis</label>
                <select id="report_basis" name="report_basis" required>
                    <option value="both" @selected($basis === 'both')>Teacher and student findings</option>
                    <option value="teachers" @selected($basis === 'teachers')>Teacher assessment only</option>
                    <option value="students" @selected($basis === 'students')>Student assessment only</option>
                </select>
                @error('report_basis') <p class="t-error">{{ $message }}</p> @enderror
            </div>
            <div class="admin-field">
                <label for="report_style">Report style</label>
                <select id="report_style" name="report_style" required>
                    @foreach(config('time.report_styles') as $key => $label)
                        <option value="{{ $key }}" @selected(old('report_style', $report->report_style ?? 'technical') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('report_style') <p class="t-error">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="time-note" style="margin-top:12px;">
            If a selected assessment has no responses for the school or period, that section is omitted automatically from the report.
        </div>
    </div>
</section>

<section class="admin-card">
    <div class="admin-card-head">
        <h2 class="admin-card-title">Partner logos on the cover</h2>
        <span class="admin-muted">Selected partners appear on the report cover.</span>
    </div>
    <div class="admin-card-body">
        @if($partners->isEmpty())
            <div class="admin-empty">No partners are available. An administrator can upload partner logos from the TiME dashboard.</div>
        @else
            <div class="time-check-grid">
                @foreach($partners as $partner)
                    <label class="time-check">
                        <input type="checkbox" name="partner_ids[]" value="{{ $partner->id }}" @checked(in_array((string) $partner->id, array_map('strval', $selectedPartners), true))>
                        <span>
                            {{ $partner->name }}
                            @if($partner->logoUrl())
                                <br><img src="{{ $partner->logoUrl() }}" alt="" style="max-height:28px;max-width:120px;margin-top:5px;">
                            @endif
                        </span>
                    </label>
                @endforeach
            </div>
        @endif
    </div>
</section>
