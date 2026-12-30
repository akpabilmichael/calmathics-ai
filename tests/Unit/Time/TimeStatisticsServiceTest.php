<?php

use App\Models\Time\TimeTeacherAssessment;
use App\Services\Time\TimeStatisticsService;
use Tests\TestCase;

uses(TestCase::class);

it('calculates distributions using valid responses and reports missing values', function () {
    $service = new TimeStatisticsService;

    $distribution = $service->distribution(
        [1, 2, 2, null, 5],
        [1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five']
    );

    expect($distribution['n'])->toBe(4)
        ->and($distribution['missing'])->toBe(1)
        ->and($distribution['rows']['2']['count'])->toBe(2)
        ->and($distribution['rows']['2']['percentage'])->toBe(50.0)
        ->and($distribution['mean'])->toBe(2.5)
        ->and($distribution['median'])->toBe(2.0);
});

it('compares only matched pre and post values', function () {
    $service = new TimeStatisticsService;

    $pre = new TimeTeacherAssessment([
        'competency_1' => 2,
        'competency_2' => 3,
    ]);

    $post = new TimeTeacherAssessment([
        'competency_1' => 4,
        'competency_2' => null,
    ]);

    $comparison = $service->comparison(collect([
        ['pre' => $pre, 'post' => $post],
    ]));

    expect($comparison['pairs'])->toBe(1)
        ->and($comparison['competencies'][1]['n'])->toBe(1)
        ->and($comparison['competencies'][1]['pre_mean'])->toBe(2.0)
        ->and($comparison['competencies'][1]['post_mean'])->toBe(4.0)
        ->and($comparison['competencies'][1]['delta'])->toBe(2.0)
        ->and($comparison['competencies'][1]['improved'])->toBe(1)
        ->and($comparison['competencies'][2]['n'])->toBe(0)
        ->and($comparison['overall_pre_mean'])->toBe(2.0)
        ->and($comparison['overall_post_mean'])->toBe(4.0);
});

it('keeps the teacher and student instruments at eleven and twenty-five areas', function () {
    expect(config('time.teacher.competencies'))->toHaveCount(11)
        ->and(config('time.student.competencies'))->toHaveCount(25)
        ->and(config('time.teacher.competencies'))->toHaveKeys(range(1, 11))
        ->and(config('time.student.competencies'))->toHaveKeys(range(1, 25));
});
