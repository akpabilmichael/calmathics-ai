@php
    $teacher = config('time.teacher');
    $models = config('time.calculator_models');
    $isPost = $phase === 'post';
    $title = $isPost ? 'Teacher Post-Training Questionnaire' : 'Teacher Pre-Training Questionnaire';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CalMathics TiME {{ $title }}</title>
    <style>
        @page { size: A4; margin: 10mm 9mm; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Inter', Arial, sans-serif; background: #F6F8FC; color: #0B1533; font-size: 10px; line-height: 1.4; }
        .sheet { width: 210mm; max-width: 100%; min-height: 297mm; margin: 20px auto; padding: 14mm 12mm; background: #fff; border: 1px solid #E3E8F1; box-shadow: 0 22px 50px -40px rgba(9, 20, 45, 0.45); }
        .head { width: 100%; border-collapse: collapse; border-bottom: 3px solid #D4A72C; margin-bottom: 8px; }
        .head td { vertical-align: middle; padding: 0 0 6px; }
        .head td:last-child { text-align: right; }
        .brand { font-size: 16px; font-weight: 800; color: #34549E; }
        .brand span { color: #D4A72C; }
        .brand small { display: block; color: #5D6B8A; font-size: 8px; letter-spacing: 0.12em; text-transform: uppercase; font-weight: 800; }
        .tag { display: inline-block; padding: 3px 8px; border-radius: 999px; background: #EEF3FF; color: #34549E; font-size: 8px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; }
        h1 { margin: 0 0 3px; font-size: 16px; }
        h2 { margin: 12px 0 5px; font-size: 11px; color: #34549E; text-transform: uppercase; letter-spacing: 0.06em; }
        p { margin: 0 0 5px; }
        .muted { color: #5D6B8A; }
        .note { background: #EEF3FF; border: 1px solid #DCE6FB; border-radius: 6px; padding: 7px 9px; margin: 8px 0 10px; color: #2C4472; font-size: 9.5px; }
        .row { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 4px; }
        .row td { width: 50%; vertical-align: top; padding: 0 6px 0 0; }
        .row td:last-child { padding: 0 0 0 6px; }
        .field { margin-bottom: 6px; }
        .field label { display: block; font-size: 8px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; color: #5D6B8A; margin-bottom: 2px; }
        .line { border-bottom: 1px solid #C9D3E6; height: 20px; }
        .options { display: block; margin: 2px 0 6px; }
        .option { display: inline-block; margin: 0 10px 3px 0; font-size: 9.5px; line-height: 1.3; vertical-align: top; }
        .box { display: inline-block; width: 9px; height: 9px; border: 1px solid #5D6B8A; border-radius: 2px; vertical-align: -1px; margin-right: 3px; }
        .likert { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .likert th, .likert td { border: 1px solid #DCE3EF; padding: 4px; vertical-align: middle; }
        .likert th { background: #F8FAFF; color: #5D6B8A; font-size: 7.5px; font-weight: 800; text-align: center; text-transform: uppercase; }
        .likert th:first-child { text-align: left; }
        .likert thead { display: table-header-group; }
        .likert td { font-size: 8.8px; }
        .likert td:first-child { width: auto; }
        .likert td.center, .likert th:not(:first-child) { width: 26px; text-align: center; }
        .likert tr:nth-child(even) td { background: #FCFDFF; }
        .circle { display: inline-block; width: 9px; height: 9px; border: 1px solid #5D6B8A; border-radius: 50%; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin: 18px auto 0; max-width: 820px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 9px 14px; border-radius: 8px; border: 1px solid #C9D3E6; background: #fff; color: #34549E; font: inherit; font-size: 12px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .btn--primary { background: #4567B7; border-color: #4567B7; color: #fff; }
        .btn--pdf { background: #F5D274; border-color: #D4A72C; color: #231A05; }
        .btn--docx { background: #4567B7; border-color: #4567B7; color: #fff; }
        .is-pdf .sheet { width: auto; min-height: 0; margin: 0; padding: 0; border: 0; box-shadow: none; }
        .is-pdf .actions { display: none; }
        .page-break { page-break-before: always; }
        @media print { body { background: #fff; } .sheet { width: auto; min-height: 0; margin: 0; padding: 0; border: 0; box-shadow: none; } .actions { display: none; } }
    </style>
</head>
<body class="{{ $forPdf ? 'is-pdf' : 'is-screen' }}">
    @if(! $forPdf)
        <div class="actions">
            <button type="button" class="btn btn--primary" onclick="window.print()">Print questionnaire</button>
            <a class="btn btn--pdf" href="{{ route('time.teacher.'.$phase.'.pdf') }}">Download PDF</a>
            <a class="btn btn--docx" href="{{ route('time.teacher.'.$phase.'.docx') }}">Download DOCX</a>
            <a class="btn" href="{{ route('time.landing') }}">Back to TiME portal</a>
        </div>
    @endif

    <div class="sheet">
        <table class="head">
            <tr>
                <td><div class="brand">Cal<span>Mathics</span><small>TiME Programme</small></div></td>
                <td><span class="tag">{{ $isPost ? 'Post-training' : 'Pre-training' }} questionnaire</span></td>
            </tr>
        </table>

        <h1>{{ $title }}</h1>
        <p class="muted">CalMathics TiME · Anonymous teacher response · Please use a black or blue pen.</p>

        <div class="note">
            This questionnaire helps CalMathics understand teachers' calculator use, perceptions and familiarity.
            Do not write your name unless the facilitator asks you to attach a participant code.
        </div>

        @if(! $isPost)
            <h2>Section A · Teacher information</h2>
            <table class="row">
                <tr>
                    <td><div class="field"><label>1. School name</label><div class="line"></div></div></td>
                    <td><div class="field"><label>2. Training session</label><div class="line"></div></div></td>
                </tr>
                <tr>
                    <td>
                        <div class="field">
                            <label>3. Sex</label>
                            <div class="options">
                                @foreach($teacher['sex'] as $label)
                                    <span class="option"><span class="box"></span>{{ $label }}</span>
                                @endforeach
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="field">
                            <label>4. Years of Mathematics teaching experience</label>
                            <div class="options">
                                @foreach($teacher['experience_bands'] as $label)
                                    <span class="option"><span class="box"></span>{{ $label }}</span>
                                @endforeach
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            <p><strong>5. Have you received any previous in-service training on scientific calculator use?</strong></p>
            <div class="options">
                <span class="option"><span class="box"></span>Yes</span>
                <span class="option"><span class="box"></span>No</span>
            </div>
            <p class="muted">If yes, provide details: __________________________________________________________________________</p>

            <h2>Section B · Calculator usage</h2>
            <p><strong>6. Which scientific calculator model(s) do you primarily use?</strong></p>
            <div class="options">
                @foreach($models as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
            <p><strong>7. Roughly what percentage of your students have access to scientific calculators during Mathematics lessons?</strong></p>
            <div class="options">
                @foreach($teacher['access_bands'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>

            <h2>Section E · Calculator competency familiarity</h2>
            <p>Please indicate your current level of understanding and familiarity with the following scientific calculator applications.</p>
            <p class="muted">1 = Not familiar · 2 = Slightly familiar · 3 = Moderately familiar · 4 = Familiar · 5 = Very familiar</p>
            @include('time.teacher.partials.paper-competencies', ['scale' => $teacher['familiarity_scale'], 'competencies' => $teacher['competencies']])

            <div class="page-break"></div>
            <h2>Section C · Perceptions and attitudes</h2>
            <p><strong>8. How much do you think students' mastery of scientific calculators can contribute to WASSCE Mathematics performance?</strong></p>
            <div class="options">
                @foreach($teacher['access_bands'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
            <p><strong>9. Which section of WASSCE do you think scientific calculators are most useful for?</strong></p>
            <div class="options">
                @foreach($teacher['wassce_sections'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
            <p><strong>10. Scientific calculator use makes students overly dependent on calculators and weakens their manual calculation skills.</strong></p>
            <div class="options">
                @foreach($teacher['agreement_scale'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
            <p><strong>11. Scientific calculator use encourages cheating in Mathematics examinations.</strong></p>
            <div class="options">
                @foreach($teacher['agreement_scale'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>

            <h2>Section D · CalMathics textbook awareness</h2>
            <p><strong>12. Which statement best describes your awareness of the CalMathics textbook?</strong></p>
            <div class="options">
                @foreach($teacher['textbook_awareness'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
        @else
            <h2>Perceptions and attitudes</h2>
            <p><strong>How much do you think students' mastery of scientific calculators can contribute to WASSCE Mathematics performance?</strong></p>
            <div class="options">
                @foreach($teacher['access_bands'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
            <p><strong>Which section of WASSCE do you think scientific calculators are most useful for?</strong></p>
            <div class="options">
                @foreach($teacher['wassce_sections'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
            <p><strong>Scientific calculator use makes students overly dependent on calculators and weakens their manual calculation skills.</strong></p>
            <div class="options">
                @foreach($teacher['agreement_scale'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
            <p><strong>Scientific calculator use encourages cheating in Mathematics examinations.</strong></p>
            <div class="options">
                @foreach($teacher['agreement_scale'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>

            <h2>Calculator competency familiarity</h2>
            <p>Please indicate your current level of understanding and familiarity with the following scientific calculator applications.</p>
            <p class="muted">1 = Not familiar · 2 = Slightly familiar · 3 = Moderately familiar · 4 = Familiar · 5 = Very familiar</p>
            @include('time.teacher.partials.paper-competencies', ['scale' => $teacher['familiarity_scale'], 'competencies' => $teacher['competencies']])

            <div class="page-break"></div>
            <h2>Training evaluation</h2>
            <p><strong>1. How relevant was the training to your Mathematics teaching?</strong></p>
            <div class="options">
                @foreach($teacher['training_relevance_scale'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
            <p><strong>2. How useful were the practical demonstrations?</strong></p>
            <div class="options">
                @foreach($teacher['training_practical_scale'] as $label)
                    <span class="option"><span class="box"></span>{{ $label }}</span>
                @endforeach
            </div>
            <p><strong>3. Which calculator applications did you find most useful?</strong> (optional)</p>
            <div class="line" style="height: 28px;"></div>
            <p><strong>4. What additional support would you require?</strong> (optional)</p>
            <div class="line" style="height: 28px;"></div>
        @endif
    </div>
</body>
</html>
