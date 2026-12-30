@php
    $meta = $snapshot['meta'] ?? [];
    $overview = $snapshot['overview'] ?? [];
    $teacher = $snapshot['teacher'] ?? [];
    $student = $snapshot['student'] ?? [];
    $comparison = $teacher['comparison'] ?? [];
    $monitoring = $snapshot['monitoring'] ?? [];
    $observed = $snapshot['observed'] ?? [];
    $ai = $report->ai_sections ?? [];
    $teacherConfig = config('time.teacher');
    $studentConfig = config('time.student');
    $calculatorModels = config('time.calculator_models');
    $school = $meta['school'] ?? null;
    $logo = $branding->dataUri($branding->logoPath());
    $schoolLogoPath = $school['logo_path'] ?? null;
    $schoolLogo = $schoolLogoPath
        ? $branding->dataUri(\Illuminate\Support\Facades\Storage::disk('public')->path($schoolLogoPath))
        : null;
    $partners = $report->partners();
    $title = $report->type === 'school' ? 'TiME School Assessment Report' : 'TiME Programme Assessment Report';
    $isTechnical = $report->isTechnical();
    $toolkit = config('time.toolkit');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report->title }}</title>
    <style>
        @page { size: A4; margin: 16mm 14mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "DejaVu Sans", Arial, Helvetica, sans-serif;
            color: #0B1533;
            font-size: 9.2pt;
            line-height: 1.55;
            background: #EEF2F8;
        }
        h1, h2, h3, h4 { margin: 0; color: #0B1533; line-height: 1.22; }
        p { margin: 0 0 6px; }
        ul { margin: 4px 0 8px; padding-left: 16px; }
        li { margin-bottom: 3px; }
        table { border-collapse: collapse; }
        .report-body { padding: 24px 0; }
        .report-page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 18px;
            padding: 16mm 14mm;
            background: #fff;
            box-shadow: 0 16px 40px -30px rgba(9, 20, 45, 0.55);
            position: relative;
        }
        .rp-toolbar {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            justify-content: center;
            padding: 10px 14px;
            background: #060D20;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .rp-toolbar a, .rp-toolbar span {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            border-radius: 7px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #DCE5F7;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }
        .rp-toolbar a:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .rp-toolbar .primary { background: #4567B7; border-color: #4567B7; color: #fff; }
        .rp-toolbar .gold { background: #D4A72C; border-color: #D4A72C; color: #231A05; }

        .cover-page { padding-top: 24mm; }
        .cover-brand-row { width: 100%; margin-bottom: 16mm; }
        .cover-brand-row td { vertical-align: middle; }
        .cover-brand-row td:first-child { width: 62%; }
        .cover-brand-row td:last-child { text-align: right; }
        .cover-brand-row .calmathics-logo { width: 62mm; }
        .cover-brand-row .school-logo { max-height: 24mm; max-width: 52mm; }
        .cover-kicker { color: #D4A72C; font-size: 8pt; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; margin-bottom: 4mm; }
        .cover-title { font-size: 26pt; font-weight: 700; color: #0B1533; margin-bottom: 5mm; }
        .cover-school { font-size: 15pt; font-weight: 700; color: #34549E; margin-bottom: 2mm; }
        .cover-location { font-size: 10pt; color: #5D6B8A; margin-bottom: 8mm; }
        .cover-meta { width: 100%; max-width: 135mm; margin-bottom: 14mm; }
        .cover-meta td { padding: 3mm 0; border-bottom: 1px solid #E3E8F1; font-size: 9pt; }
        .cover-meta td:first-child { width: 44mm; color: #5D6B8A; font-size: 7.5pt; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; }
        .cover-partners-title { margin-top: 10mm; margin-bottom: 4mm; color: #5D6B8A; font-size: 7.5pt; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; }
        .cover-partners { width: 100%; }
        .cover-partners td { width: 33%; padding: 3mm 4mm 3mm 0; vertical-align: middle; }
        .cover-partners img { max-height: 13mm; max-width: 38mm; }
        .cover-partners span { display: block; color: #5D6B8A; font-size: 7pt; margin-top: 1mm; }
        .cover-foot { position: absolute; left: 14mm; right: 14mm; bottom: 14mm; padding-top: 3mm; border-top: 1px solid #E3E8F1; color: #5D6B8A; font-size: 7.5pt; }

        .rp-h1 { font-size: 18pt; font-weight: 700; margin: 0 0 4mm; padding-bottom: 2mm; border-bottom: 2px solid #D4A72C; }
        .rp-h2 { font-size: 12.5pt; font-weight: 700; color: #34549E; margin: 7mm 0 3mm; }
        .rp-h3 { font-size: 10pt; font-weight: 700; margin: 5mm 0 2mm; color: #0B1533; }
        .rp-lead { color: #5D6B8A; font-size: 9.5pt; line-height: 1.65; margin-bottom: 4mm; }
        .rp-block { margin: 0 0 5mm; page-break-inside: avoid; }
        .rp-block h4 { font-size: 8.6pt; color: #34549E; margin-bottom: 1.5mm; }
        .rp-table { width: 100%; border: 1px solid #E3E8F1; font-size: 8pt; }
        .rp-table th, .rp-table td { padding: 1.6mm 2mm; border-bottom: 1px solid #EDF1F8; border-right: 1px solid #EDF1F8; vertical-align: top; }
        .rp-table th { background: #F8FAFF; color: #5D6B8A; font-size: 7pt; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; text-align: left; }
        .rp-table tr:last-child td { border-bottom: 0; }
        .rp-table td:last-child, .rp-table th:last-child { border-right: 0; }
        .rp-num { text-align: right; white-space: nowrap; }
        .rp-muted { color: #5D6B8A; font-size: 7.2pt; margin-top: 1.5mm; line-height: 1.45; }
        .rp-positive { color: #14624A; font-weight: 700; }
        .rp-negative { color: #8A2C1D; font-weight: 700; }
        .rp-chart-block { margin: 4mm 0 5mm; page-break-inside: avoid; }
        .rp-chart { width: 100%; height: auto; border: 1px solid #E3E8F1; }
        .rp-caption { color: #5D6B8A; font-size: 7.2pt; margin-top: 1.5mm; }
        .rp-ai { margin: 4mm 0 5mm; padding: 3mm 4mm; background: #F8FAFF; border-left: 3px solid #D4A72C; page-break-inside: avoid; }
        .rp-ai-label { color: #34549E; font-size: 7.4pt; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; margin: 2mm 0 1mm; }
        .rp-ai p { font-size: 8.4pt; line-height: 1.6; margin-bottom: 2mm; }
        .rp-ai ul { font-size: 8.4pt; line-height: 1.55; margin-bottom: 2mm; }
        .rp-note { margin: 3mm 0 4mm; padding: 2.5mm 3.5mm; border: 1px solid #F3E3B4; background: #FFF9E8; color: #6B4A08; font-size: 8pt; }
        .rp-callout { padding: 3mm 4mm; background: #EEF3FF; border: 1px solid #DCE6FB; color: #2C4472; font-size: 8.4pt; line-height: 1.6; margin: 3mm 0 4mm; }
        .rp-sep { height: 1px; background: #E3E8F1; margin: 5mm 0; }
        .rp-page-break { page-break-before: always; }

        .is-pdf { background: #fff; }
        .is-pdf .report-body { padding: 0; }
        .is-pdf .report-page { width: auto; min-height: 0; margin: 0; padding: 0; box-shadow: none; page-break-after: always; }
        .is-pdf .report-page:last-child { page-break-after: auto; }
        .is-pdf .cover-page { padding-top: 8mm; }
        .is-pdf .cover-foot { position: static; margin-top: 18mm; }
        .is-pdf .rp-toolbar { display: none; }

        @media print {
            body { background: #fff; }
            .report-body { padding: 0; }
            .report-page { width: auto; min-height: 0; margin: 0; padding: 0; box-shadow: none; page-break-after: always; }
            .report-page:last-child { page-break-after: auto; }
            .rp-toolbar { display: none; }
        }
    </style>
</head>
<body class="{{ $forPdf ? 'is-pdf' : 'is-preview' }}">
    @if(! $forPdf)
        <div class="rp-toolbar">
            <span>Report preview</span>
            <a href="{{ route('admin.time.reports.show', $report) }}">Back to report</a>
            <a class="gold" href="{{ route('admin.time.reports.pdf', $report) }}">Download PDF</a>
            <a class="primary" href="{{ route('admin.time.reports.docx', $report) }}">Download DOCX</a>
        </div>
    @endif

    <div class="report-body">
        {{-- Cover --}}
        <section class="report-page cover-page">
            <table class="cover-brand-row">
                <tr>
                    <td>
                        @if($logo)
                            <img class="calmathics-logo" src="{{ $logo }}" alt="CalMathics">
                        @endif
                    </td>
                    <td>
                        @if($schoolLogo)
                            <img class="school-logo" src="{{ $schoolLogo }}" alt="{{ $school['name'] ?? 'School' }} logo">
                        @endif
                    </td>
                </tr>
            </table>

            <div class="cover-kicker">CalMathics TiME Programme</div>
            <h1 class="cover-title">{{ $title }}</h1>

            @if($school)
                <div class="cover-school">{{ $school['name'] ?? '' }}</div>
                <div class="cover-location">{{ collect([$school['district'] ?? null, $school['region'] ?? null])->filter()->implode(', ') }}</div>
            @else
                <div class="cover-school">Ghana Senior High Schools</div>
                <div class="cover-location">Programme-wide assessment</div>
            @endif

            <table class="cover-meta">
                <tr><td>Assessment period</td><td>{{ $report->periodLabel() }}</td></tr>
                <tr><td>Report type</td><td>{{ $report->typeLabel() }}</td></tr>
                <tr><td>Report style</td><td>{{ $report->styleLabel() }}</td></tr>
                <tr><td>Report basis</td><td>{{ $report->basisLabel() }}</td></tr>
                <tr><td>Prepared by</td><td>CalMathics · Technology-Integrated Mathematics Education</td></tr>
                <tr><td>Generated</td><td>{{ $report->finalised_at?->format('j F Y') ?? now()->format('j F Y') }}</td></tr>
            </table>

            @if($partners->isNotEmpty())
                <div class="cover-partners-title">In partnership with</div>
                <table class="cover-partners">
                    @foreach($partners->chunk(3) as $chunk)
                        <tr>
                            @foreach($chunk as $partner)
                                @php $partnerLogo = $branding->dataUri($partner->logoAbsolutePath()); @endphp
                                <td>
                                    @if($partnerLogo)
                                        <img src="{{ $partnerLogo }}" alt="{{ $partner->name }}">
                                    @endif
                                    <span>{{ $partner->name }}</span>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
            @endif

            <div class="cover-foot">
                CalMathics TiME — Technology-Integrated Mathematics Education · Confidential programme report
            </div>
        </section>

        {{-- Project rationale --}}
        <section class="report-page">
            <h2 class="rp-h1">Project rationale</h2>
            <p class="rp-lead">
                The TiME assessment and reporting work is grounded in the following rationale.
            </p>

            @foreach(config('time.rationale', []) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </section>

        {{-- Executive summary --}}
        <section class="report-page">
            <h2 class="rp-h1">Executive summary</h2>
            <p class="rp-lead">
                This report presents the verified TiME assessment results for the selected period. It brings together
                teacher pre-training and post-training questionnaires, the anonymous student paper sample and the
                programme's implementation monitoring. Statistics are calculated by CalMathics before any narrative
                interpretation is generated.
            </p>

            @if(! $isTechnical)
                <div class="rp-callout">
                    <strong>Non-technical report.</strong> This version explains the meaning of the findings in plain
                    language. It focuses on what the results mean for teachers, students and WASSCE preparation, while
                    the detailed statistical tables are available in the technical version.
                </div>
            @endif

            <div class="rp-block">
                <h4>Programme at a glance</h4>
                <table class="rp-table">
                    <tr><td>Schools reached</td><td class="rp-num">{{ number_format($overview['schools'] ?? 0) }}</td></tr>
                    <tr><td>Teachers reached</td><td class="rp-num">{{ number_format($overview['teachers'] ?? 0) }}</td></tr>
                    <tr><td>Pre-training questionnaires</td><td class="rp-num">{{ number_format($overview['pre'] ?? 0) }}</td></tr>
                    <tr><td>Post-training questionnaires</td><td class="rp-num">{{ number_format($overview['post'] ?? 0) }}</td></tr>
                    <tr><td>Matched pre/post pairs</td><td class="rp-num">{{ number_format($overview['matched'] ?? 0) }}</td></tr>
                    <tr><td>Students assessed</td><td class="rp-num">{{ number_format($overview['students'] ?? 0) }}</td></tr>
                    <tr><td>Training sessions recorded</td><td class="rp-num">{{ number_format($overview['trainings'] ?? 0) }}</td></tr>
                </table>
            </div>

            @include('time.reports.partials.ai-block', ['ai' => $ai['executive_summary'] ?? []])
        </section>

        {{-- Information and methodology --}}
        <section class="report-page">
            <h2 class="rp-h1">Programme and assessment information</h2>

            <div class="rp-block">
                <table class="rp-table">
                    <tr><td>Report</td><td>{{ $report->title }}</td></tr>
                    <tr><td>Report type</td><td>{{ $report->typeLabel() }}</td></tr>
                    <tr><td>Report style</td><td>{{ $report->styleLabel() }}</td></tr>
                    <tr><td>Report basis</td><td>{{ $report->basisLabel() }}</td></tr>
                    @if($school)
                        <tr><td>School</td><td>{{ $school['name'] ?? '' }}</td></tr>
                        <tr><td>District</td><td>{{ $school['district'] ?? '—' }}</td></tr>
                        <tr><td>Region</td><td>{{ $school['region'] ?? '—' }}</td></tr>
                    @endif
                    <tr><td>Assessment period</td><td>{{ $report->periodLabel() }}</td></tr>
                    <tr><td>Instrument version</td><td>{{ $meta['instrument_version'] ?? config('time.version') }}</td></tr>
                    <tr><td>Data snapshot generated</td><td>{{ $meta['generated_at'] ?? '—' }}</td></tr>
                </table>
            </div>

            <h3 class="rp-h2">Response profile</h3>
            <div class="rp-block">
                <table class="rp-table">
                    <thead><tr><th>Response group</th><th class="rp-num">Count</th><th>How it is used</th></tr></thead>
                    <tbody>
                        <tr><td>Teachers with a pre-training questionnaire</td><td class="rp-num">{{ number_format($overview['pre'] ?? 0) }}</td><td>Pre-training distributions</td></tr>
                        <tr><td>Teachers with a post-training questionnaire</td><td class="rp-num">{{ number_format($overview['post'] ?? 0) }}</td><td>Post-training distributions</td></tr>
                        <tr><td>Matched pre/post pairs</td><td class="rp-num">{{ number_format($overview['matched'] ?? 0) }}</td><td>Matched comparison only</td></tr>
                        <tr><td>Pre-only responses</td><td class="rp-num">{{ number_format($overview['pre_only'] ?? 0) }}</td><td>Pre-training totals; not in matched comparison</td></tr>
                        <tr><td>Post-only responses</td><td class="rp-num">{{ number_format($overview['post_only'] ?? 0) }}</td><td>Post-training totals; not in matched comparison</td></tr>
                        <tr><td>Students assessed on paper</td><td class="rp-num">{{ number_format($overview['students'] ?? 0) }}</td><td>Student self-report distributions</td></tr>
                    </tbody>
                </table>
            </div>

            @if($report->include_students && ($overview['students'] ?? 0) === 0)
                <div class="rp-note">
                    Student assessment was not carried out for this school or period, so the student findings section
                    has been omitted from this report.
                </div>
            @endif

            @if($report->include_teachers && ($overview['teachers'] ?? 0) === 0)
                <div class="rp-note">
                    No teacher responses were recorded for this school or period, so the teacher findings section has
                    been omitted from this report.
                </div>
            @endif

            <div class="rp-callout">
                <strong>Data use note.</strong> Percentages use valid responses for each question. Missing responses
                are shown and are not imputed. Matched comparisons use participant codes and include only teachers
                with both questionnaires. Student self-reported confidence is not treated as demonstrated calculator
                competency.
            </div>
        </section>

        @if($report->include_teachers && ($overview['teachers'] ?? 0) > 0)
            <section class="report-page">
                <h2 class="rp-h1">Teacher findings</h2>
                <p class="rp-lead">
                    Teacher findings describe self-reported calculator use, perceptions and familiarity before and
                    after TiME training. The eleven competency areas remain consistent across both questionnaires.
                </p>

                @if($isTechnical)
                    <h3 class="rp-h2">Teacher profile</h3>
                    @include('time.reports.partials.distribution-table', ['title' => 'Sex', 'distribution' => $teacher['demographics']['sex'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'Years of Mathematics teaching experience', 'distribution' => $teacher['demographics']['experience'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'Previous in-service training on scientific calculator use', 'distribution' => $teacher['demographics']['previous_training'] ?? []])
                @endif

                @if($report->type === 'programme' && ! empty($teacher['by_school']))
                    <h3 class="rp-h2">School-level response summary</h3>
                    <div class="rp-block">
                        <table class="rp-table">
                            <thead><tr><th>School</th><th class="rp-num">Teachers</th><th class="rp-num">Pre</th><th class="rp-num">Post</th><th class="rp-num">Matched</th></tr></thead>
                            <tbody>
                                @foreach($teacher['by_school'] as $row)
                                    <tr>
                                        <td>{{ $row['school'] }}</td>
                                        <td class="rp-num">{{ number_format($row['teachers'] ?? 0) }}</td>
                                        <td class="rp-num">{{ number_format($row['pre'] ?? 0) }}</td>
                                        <td class="rp-num">{{ number_format($row['post'] ?? 0) }}</td>
                                        <td class="rp-num">{{ number_format($row['matched'] ?? 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if(($teacher['pre']['n'] ?? 0) > 0)
                    @if($isTechnical)
                        <h3 class="rp-h2">Pre-training calculator use and perceptions</h3>
                        @include('time.reports.partials.distribution-table', ['title' => 'Calculator models teachers primarily use (multi-select)', 'distribution' => $teacher['pre']['calculator_models'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'Students with access to scientific calculators during Mathematics lessons', 'distribution' => $teacher['pre']['student_access_band'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'Perceived contribution of calculator mastery to WASSCE Mathematics performance', 'distribution' => $teacher['pre']['wassce_contribution_band'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'WASSCE section where scientific calculators are most useful', 'distribution' => $teacher['pre']['wassce_section'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'Calculator use makes students overly dependent and weakens manual calculation skills', 'distribution' => $teacher['pre']['dependence_attitude'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'Calculator use encourages cheating in Mathematics examinations', 'distribution' => $teacher['pre']['cheating_attitude'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'Awareness of the CalMathics textbook', 'distribution' => $teacher['pre']['textbook_awareness'] ?? []])
                    @endif

                    <h3 class="rp-h2">Pre-training familiarity with the eleven competency areas</h3>
                    @include('time.reports.partials.chart', ['path' => $chartPaths['teacher_pre'] ?? null, 'branding' => $branding, 'alt' => 'Pre-training competency familiarity chart', 'caption' => 'Mean self-reported familiarity by competency area (1–5).'])
                    @if($isTechnical)
                        @include('time.reports.partials.competency-table', ['title' => 'Pre-training familiarity by competency area', 'competencies' => $teacher['pre']['competencies'] ?? [], 'positiveLabel' => 'Familiar'])
                    @endif
                @endif

                @include('time.reports.partials.ai-block', ['ai' => $ai['teacher_findings'] ?? []])

                @if(($teacher['post']['n'] ?? 0) > 0)
                    @if($isTechnical)
                        <h3 class="rp-h2">Post-training findings</h3>
                        @include('time.reports.partials.distribution-table', ['title' => 'Perceived contribution of calculator mastery to WASSCE Mathematics performance', 'distribution' => $teacher['post']['wassce_contribution_band'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'WASSCE section where scientific calculators are most useful', 'distribution' => $teacher['post']['wassce_section'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'Calculator use makes students overly dependent and weakens manual calculation skills', 'distribution' => $teacher['post']['dependence_attitude'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'Calculator use encourages cheating in Mathematics examinations', 'distribution' => $teacher['post']['cheating_attitude'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'Relevance of the training to Mathematics teaching', 'distribution' => $teacher['post']['training_relevance'] ?? []])
                        @include('time.reports.partials.distribution-table', ['title' => 'Usefulness of the practical demonstrations', 'distribution' => $teacher['post']['training_practical'] ?? []])

                    @endif

                    @if(! empty($teacher['post']['training_useful_apps']))
                        <div class="rp-block">
                            <h4>Which calculator applications did you find most useful?</h4>
                            <ul>
                                @foreach(array_slice($teacher['post']['training_useful_apps'], 0, 20) as $response)
                                    <li>{{ $response }}</li>
                                @endforeach
                            </ul>
                            @if(count($teacher['post']['training_useful_apps']) > 20)
                                <p class="rp-muted">Showing 20 of {{ count($teacher['post']['training_useful_apps']) }} responses.</p>
                            @endif
                        </div>
                    @endif

                    @if(! empty($teacher['post']['training_support']))
                        <div class="rp-block">
                            <h4>What additional support did teachers request?</h4>
                            <ul>
                                @foreach(array_slice($teacher['post']['training_support'], 0, 20) as $response)
                                    <li>{{ $response }}</li>
                                @endforeach
                            </ul>
                            @if(count($teacher['post']['training_support']) > 20)
                                <p class="rp-muted">Showing 20 of {{ count($teacher['post']['training_support']) }} responses.</p>
                            @endif
                        </div>
                    @endif

                    <h3 class="rp-h2">Post-training familiarity with the eleven competency areas</h3>
                    @include('time.reports.partials.chart', ['path' => $chartPaths['teacher_post'] ?? null, 'branding' => $branding, 'alt' => 'Post-training competency familiarity chart', 'caption' => 'Mean self-reported familiarity by competency area (1–5).'])
                    @if($isTechnical)
                        @include('time.reports.partials.competency-table', ['title' => 'Post-training familiarity by competency area', 'competencies' => $teacher['post']['competencies'] ?? [], 'positiveLabel' => 'Familiar'])
                    @endif
                @endif

                <div class="rp-page-break"></div>
                <h3 class="rp-h2">Matched pre-training and post-training comparison</h3>
                <p class="rp-lead">
                    {{ number_format($comparison['pairs'] ?? 0) }} teacher(s) submitted both questionnaires. The table
                    and chart below include only those matched participants.
                </p>
                @include('time.reports.partials.chart', ['path' => $chartPaths['comparison'] ?? null, 'branding' => $branding, 'alt' => 'Matched pre and post comparison chart', 'caption' => 'Mean familiarity before and after training for matched participants (1–5).'])
                @if($isTechnical)
                    @include('time.reports.partials.comparison-table', ['competencies' => $comparison['competencies'] ?? []])
                @endif
                @include('time.reports.partials.ai-block', ['ai' => $ai['comparison'] ?? []])
            </section>
        @endif

        @if($report->include_students && ($overview['students'] ?? 0) > 0)
            <section class="report-page">
                <h2 class="rp-h1">Student findings</h2>
                <p class="rp-lead">
                    Student findings come from printed paper questionnaires entered by coordinators. They describe
                    reported calculator access, experience and confidence. They do not demonstrate practical
                    calculator competency, and no mathematics-answer questions are used as evidence.
                </p>

                <h3 class="rp-h2">Student sample</h3>
                <p>Students assessed: <strong>{{ number_format($student['n'] ?? 0) }}</strong>.</p>
                @if($isTechnical)
                    @include('time.reports.partials.distribution-table', ['title' => 'SHS level', 'distribution' => $student['by_level'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'Sex', 'distribution' => $student['by_sex'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'Programme of study', 'distribution' => $student['by_programme'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'School', 'distribution' => $student['by_school'] ?? []])

                    <h3 class="rp-h2">Calculator experience</h3>
                    @include('time.reports.partials.distribution-table', ['title' => 'Level at which students began using the scientific calculator seriously', 'distribution' => $student['started_level'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'Still using the scientific calculator purchased in SHS 1', 'distribution' => $student['still_using_shs1_calculator'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'What happened to the calculator', 'distribution' => $student['calculator_fate'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'Current scientific calculator model', 'distribution' => $student['current_calculator_model'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'Scientific calculator intended for WASSCE', 'distribution' => $student['wassce_calculator_model'] ?? []])
                    @include('time.reports.partials.distribution-table', ['title' => 'WASSCE section that benefits most from calculator use', 'distribution' => $student['wassce_section'] ?? []])
                @endif

                <div class="rp-page-break"></div>
                <h3 class="rp-h2">Reported confidence across the twenty-five competency areas</h3>
                @include('time.reports.partials.chart', ['path' => $chartPaths['student'] ?? null, 'branding' => $branding, 'alt' => 'Student confidence chart', 'caption' => 'Mean reported confidence by competency area (1–5).'])
                @if($isTechnical)
                    @include('time.reports.partials.competency-table', ['title' => 'Reported student confidence by competency area', 'competencies' => $student['competencies'] ?? [], 'positiveLabel' => 'Confident'])
                @endif
                @include('time.reports.partials.ai-block', ['ai' => $ai['student_findings'] ?? []])

                @if(($observed['n'] ?? 0) > 0)
                    <h3 class="rp-h2">Observed practical competency</h3>
                    <p>Observed assessments recorded: {{ number_format($observed['n']) }}. Mean rating: {{ $observed['mean'] ?? '—' }}.</p>
                @endif
            </section>
        @endif

        <section class="report-page">
            <h2 class="rp-h1">Implementation monitoring</h2>
            <p class="rp-lead">
                Monitoring compares planned sessions and sample targets with what was recorded during the period.
            </p>

            <div class="rp-block">
                <table class="rp-table">
                    <tr><td>Training sessions recorded</td><td class="rp-num">{{ number_format($monitoring['trainings_total'] ?? 0) }}</td></tr>
                    <tr><td>Training sessions completed</td><td class="rp-num">{{ number_format($monitoring['trainings_completed'] ?? 0) }}</td></tr>
                    <tr><td>Teachers expected</td><td class="rp-num">{{ number_format($monitoring['teachers_expected'] ?? 0) }}</td></tr>
                    <tr><td>Teachers who fully participated</td><td class="rp-num">{{ number_format($monitoring['teachers_attended'] ?? 0) }}</td></tr>
                    <tr><td>Teacher attendance rate</td><td class="rp-num">{{ isset($monitoring['attendance_rate']) ? number_format((float) $monitoring['attendance_rate'], 1).'%' : '—' }}</td></tr>
                    <tr><td>Student sample target</td><td class="rp-num">{{ number_format($monitoring['students_target'] ?? 0) }}</td></tr>
                    <tr><td>Students assessed</td><td class="rp-num">{{ number_format($monitoring['students_assessed'] ?? 0) }}</td></tr>
                </table>
            </div>

            @if($isTechnical && ! empty($monitoring['sessions']))
                <h3 class="rp-h2">Training sessions</h3>
                <div class="rp-block">
                    <table class="rp-table">
                        <thead><tr><th>Session</th><th>School</th><th>Date</th><th>Status</th><th class="rp-num">Fully participated / expected</th></tr></thead>
                        <tbody>
                            @foreach($monitoring['sessions'] as $session)
                                <tr>
                                    <td>{{ $session['title'] }}</td>
                                    <td>{{ $session['school'] }}</td>
                                    <td>{{ $session['date'] ?? '—' }}</td>
                                    <td>{{ $session['status'] }}</td>
                                    <td class="rp-num">{{ number_format($session['teachers_attended'] ?? 0) }} / {{ number_format($session['teachers_expected'] ?? 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if($isTechnical && ! empty($monitoring['batches']))
                <h3 class="rp-h2">Student sample batches</h3>
                <div class="rp-block">
                    <table class="rp-table">
                        <thead><tr><th>School</th><th>Programme</th><th>Level</th><th>Date</th><th class="rp-num">Expected</th><th class="rp-num">Entered</th></tr></thead>
                        <tbody>
                            @foreach($monitoring['batches'] as $batch)
                                <tr>
                                    <td>{{ $batch['school'] }}</td>
                                    <td>{{ $batch['programme'] }}</td>
                                    <td>{{ $batch['level'] }}</td>
                                    <td>{{ $batch['assessment_date'] }}</td>
                                    <td class="rp-num">{{ number_format($batch['expected'] ?? 0) }}</td>
                                    <td class="rp-num">{{ number_format($batch['entered'] ?? 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @include('time.reports.partials.ai-block', ['ai' => $ai['implementation'] ?? []])
        </section>

        <section class="report-page">
            <h2 class="rp-h1">Conclusion</h2>
            @include('time.reports.partials.ai-block', ['ai' => $ai['conclusion'] ?? []])

            @if(($overview['teachers'] ?? 0) > 0 || ($overview['students'] ?? 0) > 0)
                <div class="rp-callout" style="margin-top: 5mm;">
                    <strong>Recommended support.</strong> {{ $toolkit['recommendation'] }}
                </div>
            @endif

            <h3 class="rp-h2">Notes on the data</h3>
            <p class="rp-muted">{{ $snapshot['data_notes']['matched_note'] ?? 'Matched responses are identified by participant code.' }}</p>
            <p class="rp-muted">{{ $snapshot['data_notes']['missing_note'] ?? 'Missing responses are reported rather than imputed.' }}</p>
            <p class="rp-muted">Self-reported familiarity, confidence and attitudes are reported separately from demonstrated practical competency.</p>

            <div class="rp-sep"></div>
            <p class="rp-muted">
                CalMathics TiME — Technology-Integrated Mathematics Education. This report was generated from the
                verified TiME assessment snapshot. AI-assisted wording should be reviewed by a programme coordinator
                before external publication.
            </p>
        </section>
    </div>
</body>
</html>
