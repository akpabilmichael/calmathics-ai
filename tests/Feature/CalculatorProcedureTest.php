<?php

use App\Support\CalculatorProcedure;

test('equals button aliases render the real equals image', function (string $token) {
    $html = CalculatorProcedure::render('[BUTTON:'.$token.']');
    $segments = CalculatorProcedure::segments('[BUTTON:'.$token.']');

    expect($html)->toContain('equals.png');
    expect($segments[0]['type'])->toBe('button');
    expect($segments[0]['name'])->toBe('equals');
    expect($segments[0]['image'])->toContain('equals.png');
})->with([
    'equals',
    'equal',
    '=',
    'equal_to',
    'equals-to',
]);

test('multi digit button tokens render each digit', function () {
    $html = CalculatorProcedure::render('[BUTTON:10]');
    $segments = CalculatorProcedure::segments('[BUTTON:10]');

    expect($html)->toContain('1.png')->toContain('0.png');
    expect($segments)->toHaveCount(2);
    expect($segments[0]['name'])->toBe('1');
    expect($segments[1]['name'])->toBe('0');
});
