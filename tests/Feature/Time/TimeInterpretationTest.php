<?php

use App\Models\Time\TimeReport;
use App\Services\Time\TimeInterpretationService;
use Illuminate\Support\Facades\Http;

it('parses the structured Anthropic interpretation response', function () {
    config(['services.anthropic.api_key' => 'test-key']);

    $section = [
        'key_findings' => ['One teacher submitted both questionnaires.'],
        'interpretation' => 'The matched data are limited but usable for internal review.',
        'implications' => ['The sample is too small for school-level generalisation.'],
        'recommendations' => ['Increase post-training completion before the next report.'],
    ];

    Http::fake([
        'https://api.anthropic.com/*' => Http::response([
            'content' => [[
                'type' => 'tool_use',
                'name' => 'submit_time_interpretation',
                'input' => [
                    'executive_summary' => $section,
                    'teacher_findings' => $section,
                    'student_findings' => $section,
                    'comparison' => $section,
                    'implementation' => $section,
                    'conclusion' => $section,
                ],
            ]],
        ], 200),
    ]);

    $report = new TimeReport([
        'report_style' => 'non_technical',
        'data_snapshot' => [
            'overview' => ['schools' => 1, 'teachers' => 1, 'students' => 0],
        ],
    ]);

    $sections = app(TimeInterpretationService::class)->generate($report);

    expect($sections)->toHaveKeys([
        'executive_summary',
        'teacher_findings',
        'student_findings',
        'comparison',
        'implementation',
        'conclusion',
    ])->and($sections['executive_summary']['key_findings'])->toBe([
        'One teacher submitted both questionnaires.',
    ]);

    Http::assertSent(function ($request) {
        return $request->url() === 'https://api.anthropic.com/v1/messages'
            && $request['tool_choice']['name'] === 'submit_time_interpretation'
            && str_contains($request['system'], 'non-technical report')
            && str_contains($request['messages'][0]['content'], 'PROJECT RATIONALE')
            && str_contains($request['messages'][0]['content'], 'PROGRAMME OBJECTIVES')
            && str_contains($request['messages'][0]['content'], 'VERIFIED DATA');
    });
});
