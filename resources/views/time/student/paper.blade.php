@php
    $student = config('time.student');
    $models = config('time.calculator_models');
    $competencies = $student['competencies'];
    $scale = $student['confidence_scale'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalMathics TiME Student Paper Questionnaire</title>
    <style>
        @page { size: A4; margin: 10mm 9mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #F6F8FC;
            color: #0B1533;
            font-size: 10.5px;
            line-height: 1.4;
        }
        .sheet {
            width: 210mm;
            max-width: 100%;
            min-height: 297mm;
            margin: 20px auto;
            padding: 14mm 12mm;
            background: #fff;
            border: 1px solid #E3E8F1;
            box-shadow: 0 22px 50px -40px rgba(9, 20, 45, 0.45);
        }
        .head { width: 100%; border-collapse: collapse; border-bottom: 3px solid #D4A72C; margin-bottom: 8px; }
        .head td { vertical-align: middle; padding: 0 0 6px; }
        .head td:last-child { text-align: right; }
        .brand { font-size: 16px; font-weight: 800; color: #34549E; letter-spacing: -0.02em; }
        .brand span { color: #D4A72C; }
        .brand small { display: block; color: #5D6B8A; font-size: 8px; letter-spacing: 0.12em; text-transform: uppercase; font-weight: 800; }
        .tag { display: inline-block; padding: 3px 8px; border-radius: 999px; background: #EEF3FF; color: #34549E; font-size: 8px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; }
        h1 { margin: 0 0 3px; font-size: 16px; }
        h2 { margin: 12px 0 5px; font-size: 11px; color: #34549E; text-transform: uppercase; letter-spacing: 0.06em; }
        p { margin: 0 0 5px; }
        strong { font-weight: 700; }
        .muted { color: #5D6B8A; }
        .note { background: #EEF3FF; border: 1px solid #DCE6FB; border-radius: 6px; padding: 7px 9px; margin: 8px 0 10px; color: #2C4472; font-size: 9.5px; }
        .row { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 4px; }
        .row td { width: 50%; vertical-align: top; padding: 0 6px 0 0; }
        .row td:last-child { padding: 0 0 0 6px; }
        .field { margin-bottom: 6px; }
        .field label { display: block; font-size: 8px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; color: #5D6B8A; margin-bottom: 2px; }
        .line { border-bottom: 1px solid #C9D3E6; height: 20px; }
        .options { display: block; margin: 2px 0 6px; }
        .option { display: inline-block; margin: 0 11px 3px 0; font-size: 9.5px; line-height: 1.3; vertical-align: top; }
        .box { display: inline-block; width: 9px; height: 9px; border: 1px solid #5D6B8A; border-radius: 2px; vertical-align: -1px; margin-right: 3px; }
        .likert { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .likert th, .likert td { border: 1px solid #DCE3EF; padding: 4px 4px; vertical-align: middle; }
        .likert th { background: #F8FAFF; color: #5D6B8A; font-size: 7.5px; font-weight: 800; text-align: center; text-transform: uppercase; letter-spacing: 0.02em; }
        .likert th:first-child { text-align: left; }
        .likert thead { display: table-header-group; }
        .likert td { font-size: 8.8px; }
        .likert td:first-child { width: auto; }
        .likert td.center, .likert th:not(:first-child) { width: 26px; text-align: center; }
        .likert tr:nth-child(even) td { background: #FCFDFF; }
        .circle { display: inline-block; width: 9px; height: 9px; border: 1px solid #5D6B8A; border-radius: 50%; }
        .foot { margin-top: 10px; padding-top: 7px; border-top: 1px solid #E3E8F1; color: #5D6B8A; font-size: 8px; line-height: 1.5; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin: 18px auto 0; max-width: 820px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 9px 14px; border-radius: 8px; border: 1px solid #C9D3E6; background: #fff; color: #34549E; font: inherit; font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .btn--primary { background: #4567B7; border-color: #4567B7; color: #fff; }
        .btn--pdf { background: #F5D274; border-color: #D4A72C; color: #231A05; }
        .btn--docx { background: #4567B7; border-color: #4567B7; color: #fff; }
        .is-pdf .sheet { width: auto; min-height: 0; margin: 0; padding: 0; border: 0; box-shadow: none; }
        .is-pdf .actions { display: none; }
        .page-break { page-break-before: always; }
        @media print {
            body { background: #fff; }
            .sheet { width: auto; min-height: 0; margin: 0; padding: 0; border: 0; box-shadow: none; }
            .actions { display: none; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body class="{{ $forPdf ? 'is-pdf' : 'is-screen' }}">
    @if(! $forPdf)
        <div class="actions">
            <button type="button" class="btn btn--primary" onclick="window.print()">Print questionnaire</button>
            <a class="btn btn--pdf" href="{{ route('time.student.paper.pdf') }}">Download PDF</a>
            <a class="btn btn--docx" href="{{ route('time.student.paper.docx') }}">Download DOCX</a>
            <a class="btn" href="{{ route('time.landing') }}">Back to TiME portal</a>
        </div>
    @endif

    <div class="sheet">
        <table class="head">
            <tr>
                <td>
                    <div class="brand">Cal<span>Mathics</span><small>TiME Programme</small></div>
                </td>
                <td>
                    <span class="tag">Student paper questionnaire</span>
                </td>
            </tr>
        </table>

        <h1>Student Scientific Calculator Survey</h1>
        <p class="muted">Senior High School sample · Anonymous response · Please use a black or blue pen.</p>

        <div class="note">
            This questionnaire measures your reported calculator access, experience and confidence. It is not a
            mathematics test and there are no right or wrong answers. Do not write your name. Tick one response per
            question unless instructed otherwise.
        </div>

        <h2>Section A · Student information</h2>
        <table class="row">
            <tr>
                <td><div class="field"><label>1. School name</label><div class="line"></div></div></td>
                <td><div class="field"><label>2. Programme of study</label><div class="line"></div></div></td>
            </tr>
            <tr>
                <td>
                    <div class="field">
                        <label>3. Level</label>
                        <div class="options">
                            @foreach($student['levels'] as $key => $label)
                                <span class="option"><span class="box"></span>{{ $label }}</span>
                            @endforeach
                        </div>
                    </div>
                </td>
                <td>
                    <div class="field">
                        <label>4. Sex</label>
                        <div class="options">
                            @foreach($student['sex'] as $key => $label)
                                <span class="option"><span class="box"></span>{{ $label }}</span>
                            @endforeach
                        </div>
                    </div>
                </td>
            </tr>
        </table>

        <h2>Section B · Calculator experience</h2>
        <p><strong>5. At what SHS level did you begin using the scientific calculator seriously?</strong></p>
        <div class="options">
            @foreach($student['started_levels'] as $key => $label)
                <span class="option"><span class="box"></span>{{ $label }}</span>
            @endforeach
        </div>

        <p><strong>6. Are you still using the scientific calculator you purchased in SHS 1?</strong></p>
        <div class="options">
            <span class="option"><span class="box"></span>Yes</span>
            <span class="option"><span class="box"></span>No</span>
        </div>

        <p><strong>7. If not, what happened to the calculator?</strong></p>
        <div class="options">
            @foreach($student['calculator_fates'] as $key => $label)
                <span class="option"><span class="box"></span>{{ $label }}</span>
            @endforeach
        </div>

        <p><strong>11. Which scientific calculator model are you currently using?</strong></p>
        <div class="options">
            @foreach($models as $key => $label)
                <span class="option"><span class="box"></span>{{ $label }}</span>
            @endforeach
        </div>

        <p><strong>12. Which scientific calculator model do you intend to use for WASSCE?</strong></p>
        <div class="options">
            @foreach($models as $key => $label)
                <span class="option"><span class="box"></span>{{ $label }}</span>
            @endforeach
        </div>

        <p><strong>13. Which WASSCE section do you think benefits most from calculator use?</strong></p>
        <div class="options">
            @foreach($student['wassce_sections'] as $key => $label)
                <span class="option"><span class="box"></span>{{ $label }}</span>
            @endforeach
        </div>

        <div class="page-break"></div>

        <h2>Section C · Calculator confidence</h2>
        <p>
            For each area below, tick the number that best describes how confident you are in using the scientific
            calculator for that area.
        </p>
        <div class="note">
            1 = Not confident · 2 = Slightly confident · 3 = Moderately confident · 4 = Confident · 5 = Very confident
        </div>

        <table class="likert">
            <thead>
                <tr>
                    <th>Competency area</th>
                    @foreach($scale as $value => $label)
                        <th>{{ $value }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($competencies as $number => $competency)
                    <tr>
                        <td><strong>{{ $number }}.</strong> {{ $competency['label'] }}</td>
                        @foreach($scale as $value => $label)
                            <td class="center"><span class="circle"></span></td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="foot">
            CalMathics TiME — Technology-Integrated Mathematics Education. This form is anonymous. The completed form
            will be entered into the TiME dashboard by a programme coordinator. If you have questions, speak to your
            Mathematics teacher or the TiME facilitator.
        </div>
    </div>
</body>
</html>
