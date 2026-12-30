<?php

use App\Support\CalculatorButtons;

test('every secondary-function sequence uses a real calculator key', function () {
    $keys = CalculatorButtons::all();

    foreach (CalculatorButtons::secondaryFunctions() as $entries) {
        foreach ($entries as $entry) {
            foreach ($entry['sequence'] as $key) {
                expect($keys)->toHaveKey($key);
            }
        }
    }
});

test('mode menu shortcuts clear the screen with AC first', function () {
    $menus = ['1', '2', '3', '4', '5', '7', '8', '9'];

    foreach ($menus as $key) {
        $entry = CalculatorButtons::secondaryFunctions()[$key][0];

        expect($entry['sequence'][0])->toBe('ac');
        expect($entry['sequence'][1])->toBe('shift');
    }
});

test('Abs is available outside CMPLX and ALPHA + CALC gives equals', function () {
    $hyp = collect(CalculatorButtons::secondaryFunctions()['hyp']);
    $calc = collect(CalculatorButtons::secondaryFunctions()['calc']);

    expect($hyp->firstWhere('function', 'Abs'))->not->toBeNull();
    expect($calc->firstWhere('function', '=')['sequence'])->toBe(['alpha', 'calc']);
});
