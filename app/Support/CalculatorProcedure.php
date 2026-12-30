<?php

namespace App\Support;

class CalculatorProcedure
{
    private const BUTTON_PATTERN = '/\[BUTTON:([^\]]+)\]/';

    private const BUTTON_ALIASES = [
        '=' => 'equals',
        'equal' => 'equals',
        'equals' => 'equals',
        'equal_to' => 'equals',
        'equals_to' => 'equals',
        '+' => 'addition',
        'add' => 'addition',
        'plus' => 'addition',
        '-' => 'subtraction',
        'subtract' => 'subtraction',
        'minus' => 'subtraction',
        '*' => 'multiplication',
        'x' => 'multiplication',
        'times' => 'multiplication',
        'multiply' => 'multiplication',
        '/' => 'division',
        'divide' => 'division',
        'decimal' => 'decimal_point',
        'point' => 'decimal_point',
        'dot' => 'decimal_point',
        'open_bracket' => 'opened_brackets',
        'opening_bracket' => 'opened_brackets',
        'left_bracket' => 'opened_brackets',
        'close_bracket' => 'closed_bracket',
        'closing_bracket' => 'closed_bracket',
        'right_bracket' => 'closed_bracket',
        'negative_sign' => 'negative',
        'minus_sign' => 'negative',
        'answer' => 'ans',
        'sqrt' => 'square_root',
        'cube_root' => 'square_root',
        'power' => 'general_power',
        'root' => 'general_power',
        'sd' => 'standard_to_decimal',
        's_to_d' => 'standard_to_decimal',
    ];

    /*
    |--------------------------------------------------------------------------
    | RENDER CALCULATOR BUTTON PROCEDURE
    |--------------------------------------------------------------------------
    |
    | Converts:
    |
    | [BUTTON:shift] → [BUTTON:mode] → [BUTTON:3]
    |
    | into HTML containing the real calculator button images.
    |
    */

    public static function render(string $text): string
    {
        return preg_replace_callback(
            self::BUTTON_PATTERN,
            function ($matches) {

                $rawButton = trim($matches[1]);
                $button = self::normaliseButtonName($rawButton);

                /*
                |--------------------------------------------------------------------------
                | HANDLE MULTI-DIGIT NUMBERS
                |--------------------------------------------------------------------------
                |
                | There is no single "10" button on the 991ES Plus.
                |
                | If the AI produces [BUTTON:10], render it as:
                |
                | [BUTTON:1] [BUTTON:0]
                |
                */

                if (
                    ctype_digit($rawButton)
                    && strlen($rawButton) > 1
                ) {

                    $html = '';

                    foreach (str_split($rawButton) as $digit) {

                        $image = CalculatorButtons::get($digit);

                        if (! $image) {
                            return $matches[0];
                        }

                        $html .= '<img
                            src="'.asset(ltrim($image, '/')).'"
                            alt="'.e($digit).'"
                            class="calculator-button"
                        >';
                    }

                    return $html;
                }

                /*
                |--------------------------------------------------------------------------
                | HANDLE NORMAL BUTTONS
                |--------------------------------------------------------------------------
                */

                $image = $button !== null
                    ? CalculatorButtons::get($button)
                    : null;

                if (! $image) {
                    return $matches[0];
                }

                return '<img
                    src="'.asset(ltrim($image, '/')).'"
                    alt="'.e($button).'"
                    class="calculator-button"
                >';
            },
            $text
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CONVERT A REPLY INTO SAFE, STRUCTURED SEGMENTS
    |--------------------------------------------------------------------------
    |
    | The browser never receives HTML from the model. Text is returned as
    | plain strings and calculator buttons as a name plus a known image
    | path, so the client can build the message with DOM nodes.
    |
    */

    public static function segments(string $text): array
    {
        $segments = [];
        $offset = 0;

        $matched = preg_match_all(
            self::BUTTON_PATTERN,
            $text,
            $matches,
            PREG_OFFSET_CAPTURE
        );

        if ($matched) {
            foreach ($matches[0] as $index => $match) {
                [$token, $position] = $match;

                if ($position > $offset) {
                    $segments[] = [
                        'type' => 'text',
                        'value' => substr($text, $offset, $position - $offset),
                    ];
                }

                foreach (self::expandButton($matches[1][$index][0]) as $segment) {
                    $segments[] = $segment;
                }

                $offset = $position + strlen($token);
            }
        }

        if ($offset < strlen($text)) {
            $segments[] = [
                'type' => 'text',
                'value' => substr($text, $offset),
            ];
        }

        return $segments;
    }

    /*
    |--------------------------------------------------------------------------
    | EXPAND ONE BUTTON MARKER
    |--------------------------------------------------------------------------
    */

    private static function expandButton(string $rawButton): array
    {
        $isMultiDigit = ctype_digit($rawButton) && strlen($rawButton) > 1;
        $button = $isMultiDigit
            ? $rawButton
            : self::normaliseButtonName($rawButton);

        if ($button === null) {
            return [[
                'type' => 'text',
                'value' => '[BUTTON:'.$rawButton.']',
            ]];
        }

        $names = $isMultiDigit
            ? str_split($rawButton)
            : [$button];

        $segments = [];

        foreach ($names as $name) {
            $image = CalculatorButtons::get($name);

            if (! $image) {
                return [[
                    'type' => 'text',
                    'value' => '[BUTTON:'.$rawButton.']',
                ]];
            }

            $segments[] = [
                'type' => 'button',
                'name' => $name,
                'label' => ucwords(str_replace('_', ' ', $name)),
                'image' => asset(ltrim($image, '/')),
            ];
        }

        return $segments;
    }

    /**
     * Map the model's common button labels to canonical image names.
     */
    private static function normaliseButtonName(string $rawButton): ?string
    {
        $name = strtolower(trim($rawButton));
        $name = str_replace([' ', '-', '→', '→'], '_', $name);
        $name = self::BUTTON_ALIASES[$name] ?? $name;

        return CalculatorButtons::get($name) ? $name : null;
    }
}
