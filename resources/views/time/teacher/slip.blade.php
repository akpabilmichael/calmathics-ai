<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiME Participant Slip — {{ $participant->participant_code }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #F6F8FC;
            color: #0B1533;
            line-height: 1.5;
        }
        .page { max-width: 560px; margin: 24px auto; padding: 0 14px; }
        .slip {
            background: #fff;
            border: 1px solid #E3E8F1;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 22px 50px -38px rgba(9, 20, 45, 0.5);
        }
        .head {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding-bottom: 12px; border-bottom: 3px solid #D4A72C; margin-bottom: 16px;
        }
        .brand { font-size: 17px; font-weight: 800; color: #34549E; letter-spacing: -0.02em; }
        .brand span { color: #D4A72C; }
        .brand small { display: block; color: #5D6B8A; font-size: 9px; letter-spacing: 0.12em; text-transform: uppercase; font-weight: 800; }
        .tag { padding: 4px 8px; border-radius: 999px; background: #EEF3FF; color: #34549E; font-size: 9px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; }
        h1 { margin: 0 0 4px; font-size: 18px; }
        p { margin: 0; }
        .muted { color: #5D6B8A; font-size: 11px; }
        .code {
            margin: 16px 0; padding: 16px 12px; border-radius: 12px;
            border: 2px dashed #B9C8EA; background: #EEF3FF; text-align: center;
        }
        .code strong { font-size: 26px; letter-spacing: 0.06em; color: #34549E; word-break: break-all; }
        .code small { display: block; margin-top: 3px; color: #5D6B8A; font-size: 9px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        td { padding: 7px 0; border-bottom: 1px solid #EDF1F8; font-size: 11.5px; vertical-align: top; }
        td:first-child { width: 38%; color: #5D6B8A; font-weight: 700; font-size: 10px; text-transform: uppercase; letter-spacing: 0.05em; }
        .foot { margin-top: 14px; padding-top: 10px; border-top: 1px solid #E3E8F1; color: #5D6B8A; font-size: 9.5px; line-height: 1.6; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin: 0 auto 18px; max-width: 560px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 9px 14px; border-radius: 8px; border: 1px solid #C9D3E6;
            background: #fff; color: #34549E; font: inherit; font-size: 12px; font-weight: 700;
            text-decoration: none; cursor: pointer;
        }
        .btn--primary { background: #4567B7; border-color: #4567B7; color: #fff; }
        .btn--pdf { background: #F5D274; border-color: #D4A72C; color: #231A05; }
        @media print {
            body { background: #fff; }
            .page { margin: 0; max-width: none; padding: 0; }
            .slip { border: 0; box-shadow: none; border-radius: 0; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    @if(! $forPdf)
        <div class="actions" style="margin-top: 18px;">
            <button type="button" class="btn btn--primary" onclick="window.print()">Print this slip</button>
            <a class="btn btn--pdf" href="{{ route('time.teacher.slip.pdf', $participant) }}">Download PDF</a>
            <a class="btn" href="{{ route('time.teacher.confirmation', $participant) }}">Back to confirmation</a>
        </div>
    @endif

    <div class="page">
        <div class="slip">
            <div class="head">
                <div class="brand">Cal<span>Mathics</span><small>TiME Programme</small></div>
                <span class="tag">Participant slip</span>
            </div>

            <h1>Keep this participant code</h1>
            <p class="muted">You will need this code to complete the post-training questionnaire.</p>

            <div class="code">
                <strong>{{ $participant->participant_code }}</strong>
                <small>Participant code</small>
            </div>

            <table>
                <tr><td>School</td><td>{{ $participant->school?->name ?? '—' }}</td></tr>
                <tr><td>District / region</td><td>{{ $participant->school?->locationLabel() ?: '—' }}</td></tr>
                <tr><td>Training session</td><td>{{ $participant->training?->title ?? '—' }}</td></tr>
                <tr><td>Pre-training</td><td>{{ $participant->pre_completed_at?->format('j M Y, g:ia') ?? 'Not submitted' }}</td></tr>
                <tr><td>Post-training</td><td>{{ $participant->post_completed_at?->format('j M Y, g:ia') ?? 'Not yet submitted' }}</td></tr>
                <tr><td>Match status</td><td>{{ $participant->matchLabel() }}</td></tr>
            </table>

            <div class="foot">
                This slip contains no personal identity information. Keep it safe or take a screenshot.
                CalMathics TiME — Technology-Integrated Mathematics Education.<br>
                Printed {{ now()->format('j F Y, g:ia') }}.
            </div>
        </div>
    </div>
</body>
</html>
