<?php

namespace App\Support;

class CalculatorButtons
{
    /*
    |--------------------------------------------------------------------------
    | CALCULATOR BUTTON IMAGE LIBRARY
    |--------------------------------------------------------------------------
    |
    | Each button name points to its real image inside:
    |
    | public/calculator/buttons/
    |
    */

    public static function all(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | NUMBER BUTTONS
            |--------------------------------------------------------------------------
            */

            '0' => '/calculator/buttons/0.png',
            '1' => '/calculator/buttons/1.png',
            '2' => '/calculator/buttons/2.png',
            '3' => '/calculator/buttons/3.png',
            '4' => '/calculator/buttons/4.png',
            '5' => '/calculator/buttons/5.png',
            '6' => '/calculator/buttons/6.png',
            '7' => '/calculator/buttons/7.png',
            '8' => '/calculator/buttons/8.png',
            '9' => '/calculator/buttons/9.png',


            /*
            |--------------------------------------------------------------------------
            | BASIC OPERATIONS
            |--------------------------------------------------------------------------
            */

            'addition' => '/calculator/buttons/addition.png',
            'subtraction' => '/calculator/buttons/subtraction.png',
            'multiplication' => '/calculator/buttons/multiplication.png',
            'division' => '/calculator/buttons/division.png',
            'equals' => '/calculator/buttons/equals.png',


            /*
            |--------------------------------------------------------------------------
            | CALCULATOR CONTROL
            |--------------------------------------------------------------------------
            */

            'ac' => '/calculator/buttons/ac.png',
            'del' => '/calculator/buttons/del.png',
            'shift' => '/calculator/buttons/shift.png',
            'alpha' => '/calculator/buttons/alpha.png',
            'mode' => '/calculator/buttons/mode.png',
            'setup' => '/calculator/buttons/setup.png',
            'ans' => '/calculator/buttons/ans.png',
            'calc' => '/calculator/buttons/calc.png',


            /*
            |--------------------------------------------------------------------------
            | NAVIGATION
            |--------------------------------------------------------------------------
            */

            'replay_up' => '/calculator/buttons/replay_up.png',
            'replay_down' => '/calculator/buttons/replay_down.png',
            'replay_left' => '/calculator/buttons/replay_left.png',
            'replay_right' => '/calculator/buttons/replay_right.png',


            /*
            |--------------------------------------------------------------------------
            | TRIGONOMETRY
            |--------------------------------------------------------------------------
            */

            'sin' => '/calculator/buttons/sin.png',
            'cos' => '/calculator/buttons/cos.png',
            'tan' => '/calculator/buttons/tan.png',
            'inverse' => '/calculator/buttons/inverse.png',
            'hyp' => '/calculator/buttons/hyp.png',


            /*
            |--------------------------------------------------------------------------
            | POWERS AND ROOTS
            |--------------------------------------------------------------------------
            */

            'square' => '/calculator/buttons/square.png',
            'square_root' => '/calculator/buttons/square_root.png',
            'general_power' => '/calculator/buttons/general_power.png',


            /*
            |--------------------------------------------------------------------------
            | FRACTIONS AND BRACKETS
            |--------------------------------------------------------------------------
            */

            'fraction' => '/calculator/buttons/fraction.png',
            'opened_brackets' => '/calculator/buttons/opened_brackets.png',
            'closed_bracket' => '/calculator/buttons/closed_bracket.png',


            /*
            |--------------------------------------------------------------------------
            | LOGARITHMS
            |--------------------------------------------------------------------------
            */

            'ln' => '/calculator/buttons/ln.png',
            'log_base10' => '/calculator/buttons/log_base10.png',
            'log_for_all_bases' => '/calculator/buttons/log_for_all_bases.png',


            /*
            |--------------------------------------------------------------------------
            | OTHER FUNCTIONS
            |--------------------------------------------------------------------------
            */

            'negative' => '/calculator/buttons/negative.png',
            'decimal_point' => '/calculator/buttons/decimal_point.png',
            'degree_minute_second' => '/calculator/buttons/degree_minute_second.png',
            'standard_to_decimal' => '/calculator/buttons/standard_to_decimal.png',
            'scientific_notation' => '/calculator/buttons/scientific_notation.png',
            'eng' => '/calculator/buttons/eng.png',
            'm_plus' => '/calculator/buttons/m+.png',
            'recall' => '/calculator/buttons/recall.png',
            'integration' => '/calculator/buttons/integration.png',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | GET ONE BUTTON
    |--------------------------------------------------------------------------
    */

    public static function get(string $button): ?string
    {
        return self::all()[$button] ?? null;
    }


    /*
    |--------------------------------------------------------------------------
    | KEY KNOWLEDGE
    |--------------------------------------------------------------------------
    |
    | The 991ES Plus key functions used by the games AI. Keeping this in one
    | place stops the question generator from inventing key names or mixing
    | up primary and SHIFT functions.
    |
    */

    public static function knowledge(): array
    {
        return [
            '0' => ['label' => '0', 'primary' => 'Enters the digit zero.', 'secondary' => 'After AC, SHIFT + 0 opens Rnd (rounding).'],
            '1' => ['label' => '1', 'primary' => 'Enters the digit one.', 'secondary' => 'After AC and with STAT mode active, SHIFT + 1 opens the STAT menu.'],
            '2' => ['label' => '2', 'primary' => 'Enters the digit two.', 'secondary' => 'After AC and with CMPLX mode active, SHIFT + 2 opens the CMPLX menu.'],
            '3' => ['label' => '3', 'primary' => 'Enters the digit three.', 'secondary' => 'After AC and with BASE-N mode active, SHIFT + 3 opens the BASE menu.'],
            '4' => ['label' => '4', 'primary' => 'Enters the digit four.', 'secondary' => 'After AC and with MATRIX mode active, SHIFT + 4 opens the MATRIX menu.'],
            '5' => ['label' => '5', 'primary' => 'Enters the digit five.', 'secondary' => 'After AC and with VECTOR mode active, SHIFT + 5 opens the VECTOR menu.'],
            '6' => ['label' => '6', 'primary' => 'Enters the digit six.', 'secondary' => 'No dedicated menu shortcut on the 991ES Plus.'],
            '7' => ['label' => '7', 'primary' => 'Enters the digit seven.', 'secondary' => 'After AC, SHIFT + 7 opens the CONST menu.'],
            '8' => ['label' => '8', 'primary' => 'Enters the digit eight.', 'secondary' => 'After AC, SHIFT + 8 opens the CONV menu.'],
            '9' => ['label' => '9', 'primary' => 'Enters the digit nine.', 'secondary' => 'After AC, SHIFT + 9 opens the CLR menu.'],
            'shift' => ['label' => 'SHIFT', 'primary' => 'Activates the orange/yellow secondary function printed above a key.', 'secondary' => 'Locks the keypad into SHIFT mode for the next key press.'],
            'alpha' => ['label' => 'ALPHA', 'primary' => 'Activates the red letter or variable printed above a key (A to F, X, Y, M).', 'secondary' => 'Enters ALPHA input mode for the next key press.'],
            'mode' => ['label' => 'MODE', 'primary' => 'Chooses the calculation mode (COMP, CMPLX, STAT, BASE-N, EQN, MATRIX, TABLE, VECTOR).', 'secondary' => 'SHIFT + MODE opens SETUP.'],
            'setup' => ['label' => 'SETUP', 'primary' => 'Opens display, contrast and calculation settings.', 'secondary' => 'Opens the SETUP menu.'],
            'ac' => ['label' => 'AC', 'primary' => 'Clears the current calculation and display. Always clear with AC before opening a mode menu.', 'secondary' => 'SHIFT + AC turns the calculator off.'],
            'del' => ['label' => 'DEL', 'primary' => 'Deletes the character or entry at the cursor.', 'secondary' => 'SHIFT + DEL switches between insert and overwrite mode (INS).'],
            'ans' => ['label' => 'Ans', 'primary' => 'Recalls the last calculated answer.', 'secondary' => 'SHIFT + Ans opens the DRG angle-unit conversion menu.'],
            'calc' => ['label' => 'CALC', 'primary' => 'Stores an expression and calculates it using values you supply for its variables.', 'secondary' => 'SHIFT + CALC gives SOLVE; ALPHA + CALC gives the equals sign.'],
            'sin' => ['label' => 'sin', 'primary' => 'Sine of an angle.', 'secondary' => 'SHIFT + sin gives sin⁻¹ (inverse sine).'],
            'cos' => ['label' => 'cos', 'primary' => 'Cosine of an angle.', 'secondary' => 'SHIFT + cos gives cos⁻¹ (inverse cosine).'],
            'tan' => ['label' => 'tan', 'primary' => 'Tangent of an angle.', 'secondary' => 'SHIFT + tan gives tan⁻¹ (inverse tangent).'],
            'inverse' => ['label' => 'x⁻¹', 'primary' => 'Reciprocal of a value.', 'secondary' => 'SHIFT + x⁻¹ gives x! (factorial).'],
            'hyp' => ['label' => 'hyp', 'primary' => 'Prefix for hyperbolic functions (sinh, cosh, tanh).', 'secondary' => 'SHIFT + hyp gives Abs; ALPHA + hyp gives variable C.'],
            'square' => ['label' => 'x²', 'primary' => 'Squares a value. In BASE-N mode this key selects DEC.', 'secondary' => 'SHIFT + x² gives x³ (cube).'],
            'square_root' => ['label' => '√', 'primary' => 'Square root of a value.', 'secondary' => 'SHIFT + √ gives the cube root.'],
            'general_power' => ['label' => 'x^□', 'primary' => 'Raises a base to any power. In BASE-N mode this key selects HEX.', 'secondary' => 'SHIFT + x^□ gives the nth-root template.'],
            'fraction' => ['label' => 'a/b', 'primary' => 'Inserts a fraction or mixed-number template.', 'secondary' => 'SHIFT + a/b switches between mixed-number and improper-fraction forms (d/c).'],
            'opened_brackets' => ['label' => '(', 'primary' => 'Opens a bracket.', 'secondary' => 'SHIFT + ( enters the percentage sign %.'],
            'closed_bracket' => ['label' => ')', 'primary' => 'Closes a bracket.', 'secondary' => 'SHIFT + ) enters a comma; ALPHA + ) enters variable X.'],
            'ln' => ['label' => 'ln', 'primary' => 'Natural logarithm (base e). In BASE-N mode this key selects OCT.', 'secondary' => 'SHIFT + ln gives e^x.'],
            'log_base10' => ['label' => 'log', 'primary' => 'Logarithm to base 10. In BASE-N mode this key selects BIN.', 'secondary' => 'SHIFT + log gives 10^x.'],
            'log_for_all_bases' => ['label' => 'log_□', 'primary' => 'Logarithm to any base.', 'secondary' => 'SHIFT + log_□ opens the Sum (Σ) menu.'],
            'negative' => ['label' => '(-)', 'primary' => 'Enters a negative sign, different from subtraction.', 'secondary' => 'SHIFT + (-) gives ∠ in CMPLX mode; ALPHA + (-) gives variable A.'],
            'decimal_point' => ['label' => '.', 'primary' => 'Enters the decimal point.', 'secondary' => 'SHIFT + . gives Ran#; ALPHA + . gives RanInt.'],
            'degree_minute_second' => ['label' => '°′″', 'primary' => 'Enters degrees, minutes and seconds.', 'secondary' => 'SHIFT + °′″ gives the DMS conversion (←); ALPHA + °′″ gives variable B.'],
            'standard_to_decimal' => ['label' => 'S⇔D', 'primary' => 'Toggles a result between fraction/exact form and decimal form.', 'secondary' => 'No separate secondary function; use SHIFT + fraction for mixed/improper form.'],
            'scientific_notation' => ['label' => '×10^x', 'primary' => 'Enters a number in scientific notation (EXP).', 'secondary' => 'SHIFT + ×10^x gives π; ALPHA + ×10^x gives e.'],
            'eng' => ['label' => 'ENG', 'primary' => 'Converts a result to engineering notation.', 'secondary' => 'SHIFT + ENG gives the engineering shift (←); ALPHA + ENG gives i in CMPLX mode.'],
            'm_plus' => ['label' => 'M+', 'primary' => 'Adds the displayed value to independent memory.', 'secondary' => 'SHIFT + M+ gives M−; ALPHA + M+ gives M.'],
            'recall' => ['label' => 'RCL', 'primary' => 'Recalls a value stored in memory.', 'secondary' => 'SHIFT + RCL gives STO (store a value in memory).'],
            'integration' => ['label' => '∫dx', 'primary' => 'Numerical integration.', 'secondary' => 'SHIFT + ∫dx gives numerical differentiation d/dx.'],
            'replay_up' => ['label' => '▲', 'primary' => 'Recalls earlier calculations or moves the cursor up.', 'secondary' => 'Moves up through calculation history.'],
            'replay_down' => ['label' => '▼', 'primary' => 'Moves to the next line of a fraction or calculation history.', 'secondary' => 'Moves down through calculation history.'],
            'replay_left' => ['label' => '◀', 'primary' => 'Moves the cursor left.', 'secondary' => 'Moves the cursor left.'],
            'replay_right' => ['label' => '▶', 'primary' => 'Moves the cursor right.', 'secondary' => 'Moves the cursor right.'],
            'equals' => ['label' => '=', 'primary' => 'Executes the calculation.', 'secondary' => 'No dedicated secondary function; ALPHA + CALC gives the equals sign.'],
            'addition' => ['label' => '+', 'primary' => 'Addition.', 'secondary' => 'SHIFT + + gives Pol (rectangular to polar).'],
            'subtraction' => ['label' => '−', 'primary' => 'Subtraction.', 'secondary' => 'SHIFT + − gives Rec (polar to rectangular).'],
            'multiplication' => ['label' => '×', 'primary' => 'Multiplication.', 'secondary' => 'SHIFT + × gives nPr (permutation).'],
            'division' => ['label' => '÷', 'primary' => 'Division.', 'secondary' => 'SHIFT + ÷ gives nCr (combination).'],
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | SECONDARY FUNCTIONS AND SHORTCUTS
    |--------------------------------------------------------------------------
    |
    | This is the project knowledge base for the functions printed above the
    | keys. Menu shortcuts include AC because the screen is cleared before a
    | mode menu is opened.
    |
    */

    public static function secondaryFunctions(): array
    {
        return [
            '0' => [
                ['function' => 'Rnd', 'sequence' => ['ac', 'shift', '0'], 'mode' => 'COMP', 'note' => 'Rounds a value.'],
            ],
            '1' => [
                ['function' => 'STAT menu', 'sequence' => ['ac', 'shift', '1'], 'mode' => 'STAT', 'note' => 'Enter STAT mode first, then AC, SHIFT, 1.'],
            ],
            '2' => [
                ['function' => 'CMPLX menu', 'sequence' => ['ac', 'shift', '2'], 'mode' => 'CMPLX', 'note' => 'Enter CMPLX mode first.'],
            ],
            '3' => [
                ['function' => 'BASE menu', 'sequence' => ['ac', 'shift', '3'], 'mode' => 'BASE-N', 'note' => 'Enter BASE-N mode first.'],
            ],
            '4' => [
                ['function' => 'MATRIX menu', 'sequence' => ['ac', 'shift', '4'], 'mode' => 'MATRIX', 'note' => 'Enter MATRIX mode first.'],
            ],
            '5' => [
                ['function' => 'VECTOR menu', 'sequence' => ['ac', 'shift', '5'], 'mode' => 'VECTOR', 'note' => 'Enter VECTOR mode first.'],
            ],
            '6' => [],
            '7' => [
                ['function' => 'CONST menu', 'sequence' => ['ac', 'shift', '7'], 'mode' => 'Any except BASE-N', 'note' => 'Scientific constants.'],
            ],
            '8' => [
                ['function' => 'CONV menu', 'sequence' => ['ac', 'shift', '8'], 'mode' => 'Any except BASE-N', 'note' => 'Metric conversions.'],
            ],
            '9' => [
                ['function' => 'CLR menu', 'sequence' => ['ac', 'shift', '9'], 'mode' => 'Any', 'note' => 'Clear setup or memory.'],
            ],
            'ac' => [
                ['function' => 'OFF', 'sequence' => ['shift', 'ac'], 'mode' => 'Any', 'note' => 'Turns the calculator off.'],
            ],
            'del' => [
                ['function' => 'INS', 'sequence' => ['shift', 'del'], 'mode' => 'Any', 'note' => 'Toggles insert/overwrite mode.'],
            ],
            'decimal_point' => [
                ['function' => 'Ran#', 'sequence' => ['shift', 'decimal_point'], 'mode' => 'COMP', 'note' => 'Random number.'],
                ['function' => 'RanInt', 'sequence' => ['alpha', 'decimal_point'], 'mode' => 'COMP', 'note' => 'Random integer.'],
            ],
            'scientific_notation' => [
                ['function' => 'π', 'sequence' => ['shift', 'scientific_notation'], 'mode' => 'Any', 'note' => 'Pi constant.'],
                ['function' => 'e', 'sequence' => ['alpha', 'scientific_notation'], 'mode' => 'Any', 'note' => 'Euler constant.'],
            ],
            'ans' => [
                ['function' => 'DRG', 'sequence' => ['shift', 'ans'], 'mode' => 'Any', 'note' => 'Angle-unit conversion.'],
            ],
            'addition' => [
                ['function' => 'Pol', 'sequence' => ['shift', 'addition'], 'mode' => 'COMP', 'note' => 'Rectangular to polar conversion.'],
            ],
            'subtraction' => [
                ['function' => 'Rec', 'sequence' => ['shift', 'subtraction'], 'mode' => 'COMP', 'note' => 'Polar to rectangular conversion.'],
            ],
            'multiplication' => [
                ['function' => 'nPr', 'sequence' => ['shift', 'multiplication'], 'mode' => 'COMP', 'note' => 'Permutation.'],
            ],
            'division' => [
                ['function' => 'nCr', 'sequence' => ['shift', 'division'], 'mode' => 'COMP', 'note' => 'Combination.'],
            ],
            'recall' => [
                ['function' => 'STO', 'sequence' => ['shift', 'recall'], 'mode' => 'Any', 'note' => 'Store a value in a variable.'],
            ],
            'eng' => [
                ['function' => 'Engineering shift', 'sequence' => ['shift', 'eng'], 'mode' => 'Any', 'note' => 'Engineering notation shift (←).'],
                ['function' => 'i', 'sequence' => ['alpha', 'eng'], 'mode' => 'CMPLX', 'note' => 'Imaginary unit.'],
            ],
            'opened_brackets' => [
                ['function' => '%', 'sequence' => ['shift', 'opened_brackets'], 'mode' => 'Any', 'note' => 'Percentage sign.'],
            ],
            'closed_bracket' => [
                ['function' => 'Comma', 'sequence' => ['shift', 'closed_bracket'], 'mode' => 'Any', 'note' => 'Comma separator.'],
                ['function' => 'X', 'sequence' => ['alpha', 'closed_bracket'], 'mode' => 'Any', 'note' => 'Variable X.'],
            ],
            'fraction' => [
                ['function' => 'd/c', 'sequence' => ['shift', 'fraction'], 'mode' => 'COMP', 'note' => 'Improper-fraction form.'],
            ],
            'm_plus' => [
                ['function' => 'M−', 'sequence' => ['shift', 'm_plus'], 'mode' => 'Any', 'note' => 'Subtract from independent memory.'],
                ['function' => 'M', 'sequence' => ['alpha', 'm_plus'], 'mode' => 'Any', 'note' => 'Independent memory variable.'],
            ],
            'negative' => [
                ['function' => '∠', 'sequence' => ['shift', 'negative'], 'mode' => 'CMPLX', 'note' => 'Angle symbol for polar complex numbers.'],
                ['function' => 'A', 'sequence' => ['alpha', 'negative'], 'mode' => 'Any', 'note' => 'Variable A; also the hex digit A in BASE-N.'],
            ],
            'degree_minute_second' => [
                ['function' => 'DMS conversion (←)', 'sequence' => ['shift', 'degree_minute_second'], 'mode' => 'Any', 'note' => 'Sexagesimal conversion.'],
                ['function' => 'B', 'sequence' => ['alpha', 'degree_minute_second'], 'mode' => 'Any', 'note' => 'Variable B; also the hex digit B in BASE-N.'],
            ],
            'hyp' => [
                ['function' => 'Abs', 'sequence' => ['shift', 'hyp'], 'mode' => 'Any', 'note' => 'Absolute value; not CMPLX-only.'],
                ['function' => 'C', 'sequence' => ['alpha', 'hyp'], 'mode' => 'Any', 'note' => 'Variable C; also the hex digit C in BASE-N.'],
            ],
            'sin' => [
                ['function' => 'sin⁻¹', 'sequence' => ['shift', 'sin'], 'mode' => 'Any', 'note' => 'Inverse sine.'],
                ['function' => 'D', 'sequence' => ['alpha', 'sin'], 'mode' => 'Any', 'note' => 'Variable D; also the hex digit D in BASE-N.'],
            ],
            'cos' => [
                ['function' => 'cos⁻¹', 'sequence' => ['shift', 'cos'], 'mode' => 'Any', 'note' => 'Inverse cosine.'],
                ['function' => 'E', 'sequence' => ['alpha', 'cos'], 'mode' => 'Any', 'note' => 'Variable E; also the hex digit E in BASE-N.'],
            ],
            'tan' => [
                ['function' => 'tan⁻¹', 'sequence' => ['shift', 'tan'], 'mode' => 'Any', 'note' => 'Inverse tangent.'],
                ['function' => 'F', 'sequence' => ['alpha', 'tan'], 'mode' => 'Any', 'note' => 'Variable F; also the hex digit F in BASE-N.'],
            ],
            'square_root' => [
                ['function' => 'Cube root', 'sequence' => ['shift', 'square_root'], 'mode' => 'COMP', 'note' => 'Cube root template.'],
            ],
            'square' => [
                ['function' => 'Cube', 'sequence' => ['shift', 'square'], 'mode' => 'COMP', 'note' => 'Raises a number to the power 3.'],
                ['function' => 'DEC', 'sequence' => ['square'], 'mode' => 'BASE-N', 'note' => 'Selects decimal base; no SHIFT needed in BASE-N.'],
            ],
            'general_power' => [
                ['function' => 'General root', 'sequence' => ['shift', 'general_power'], 'mode' => 'COMP', 'note' => 'Any root template.'],
                ['function' => 'HEX', 'sequence' => ['general_power'], 'mode' => 'BASE-N', 'note' => 'Selects hexadecimal base.'],
            ],
            'log_base10' => [
                ['function' => '10^x', 'sequence' => ['shift', 'log_base10'], 'mode' => 'COMP', 'note' => 'Power of 10.'],
                ['function' => 'BIN', 'sequence' => ['log_base10'], 'mode' => 'BASE-N', 'note' => 'Selects binary base.'],
            ],
            'ln' => [
                ['function' => 'e^x', 'sequence' => ['shift', 'ln'], 'mode' => 'COMP', 'note' => 'Power of e.'],
                ['function' => 'OCT', 'sequence' => ['ln'], 'mode' => 'BASE-N', 'note' => 'Selects octal base.'],
            ],
            'calc' => [
                ['function' => 'SOLVE', 'sequence' => ['shift', 'calc'], 'mode' => 'COMP', 'note' => 'Numerical equation solver.'],
                ['function' => '=', 'sequence' => ['alpha', 'calc'], 'mode' => 'Any', 'note' => 'Equals sign.'],
            ],
            'integration' => [
                ['function' => 'd/dx', 'sequence' => ['shift', 'integration'], 'mode' => 'COMP', 'note' => 'Numerical differentiation.'],
            ],
            'inverse' => [
                ['function' => 'x!', 'sequence' => ['shift', 'inverse'], 'mode' => 'COMP', 'note' => 'Factorial.'],
            ],
            'log_for_all_bases' => [
                ['function' => 'Σ', 'sequence' => ['shift', 'log_for_all_bases'], 'mode' => 'COMP', 'note' => 'Summation menu.'],
            ],
            'equals' => [],
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | KEYBOARD COLOUR LEGEND
    |--------------------------------------------------------------------------
    */

    public static function colourLegend(): array
    {
        return [
            'orange' => 'Orange/yellow key markings are SHIFT functions. Press SHIFT first, then the key.',
            'red' => 'Red key markings are ALPHA functions. Press ALPHA first to type a letter, variable or symbol.',
            'violet' => 'Violet/purple markings are CMPLX-mode functions. Switch to CMPLX mode before using them.',
            'blue' => 'Blue (green on some units) markings are BASE-N-mode functions. Switch to BASE-N mode before using them.',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | CANONICAL SEQUENCE RULES
    |--------------------------------------------------------------------------
    */

    public static function sequenceRules(): array
    {
        return [
            'fraction' => 'fraction, numerator digits, replay_down, denominator digits, equals',
            'fraction_to_decimal' => 'standard_to_decimal (S⇔D) after the fraction result; never re-enter the fraction',
            'decimal_to_fraction' => 'standard_to_decimal (S⇔D) on the decimal result',
            'percentage' => 'shift, opened_brackets',
            'square_root' => 'square_root, number, equals',
            'square' => 'number, square, equals',
            'power' => 'base, general_power, exponent, equals',
            'reciprocal' => 'number, inverse, equals',
            'negative' => 'negative, number',
            'log_base10' => 'log_base10, number, closed_bracket, equals',
            'natural_log' => 'ln, number, closed_bracket, equals',
            'antilog_base10' => 'shift, log_base10, exponent, closed_bracket, equals',
            'scientific_notation' => 'number, scientific_notation, exponent',
            'trigonometry' => 'sin/cos/tan, angle, closed_bracket, equals',
            'inverse_trigonometry' => 'shift, sin/cos/tan, value, closed_bracket, equals',
            'factorial' => 'number, shift, inverse',
            'memory_store' => 'value, shift, recall',
            'memory_add' => 'value, m_plus',
            'last_answer' => 'ans',
            'stat_menu' => 'mode, 3 (STAT), ac, shift, 1',
            'complex_menu' => 'mode, 2 (CMPLX), ac, shift, 2',
            'base_menu' => 'mode, 4 (BASE-N), ac, shift, 3',
            'matrix_menu' => 'mode, 6 (MATRIX), ac, shift, 4',
            'vector_menu' => 'mode, 8 (VECTOR), ac, shift, 5',
            'constants_menu' => 'ac, shift, 7',
            'conversions_menu' => 'ac, shift, 8',
            'clear_menu' => 'ac, shift, 9',
            'turn_off' => 'shift, ac',
            'insert_mode' => 'shift, del',
            'polar' => 'shift, addition',
            'rectangular' => 'shift, subtraction',
            'combination' => 'shift, division',
            'permutation' => 'shift, multiplication',
            'absolute_value' => 'shift, hyp',
            'solve' => 'shift, calc',
            'equals_symbol' => 'alpha, calc',
            'mixed_improper' => 'shift, fraction',
            'cube_root' => 'shift, square_root',
            'ten_to_power' => 'shift, log_base10',
            'e_to_power' => 'shift, ln',
            'pi' => 'shift, scientific_notation',
            'e_constant' => 'alpha, scientific_notation',
            'imaginary_unit' => 'alpha, eng (CMPLX mode)',
            'random_number' => 'shift, decimal_point',
            'random_integer' => 'alpha, decimal_point',
            'angle_unit_menu' => 'shift, ans',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | PROMPT SUMMARY
    |--------------------------------------------------------------------------
    |
    | A compact, authoritative reference injected into the games AI prompt.
    |
    */

    public static function promptSummary(): string
    {
        $keys = collect(self::knowledge())
            ->map(function (array $key, string $name) {
                return "- {$name}: {$key['label']} — {$key['primary']} {$key['secondary']}";
            })
            ->implode("\n");

        $colours = collect(self::colourLegend())
            ->map(fn (string $meaning, string $colour) => "- {$colour}: {$meaning}")
            ->implode("\n");

        $sequences = collect(self::sequenceRules())
            ->map(fn (string $sequence, string $task) => "- {$task}: {$sequence}")
            ->implode("\n");

        $secondary = collect(self::secondaryFunctions())
            ->map(function (array $entries, $key) {
                $label = self::knowledge()[$key]['label'] ?? (string) $key;

                return collect($entries)
                    ->map(function (array $entry) use ($label) {
                        $sequence = implode(', ', $entry['sequence']);

                        return "- {$label} key: {$entry['function']} = {$sequence} ({$entry['mode']})";
                    })
                    ->implode("\n");
            })
            ->filter()
            ->implode("\n");

        return "CANONICAL 991ES PLUS KEYS\n\n"
            . "Use only these key names in button_sequence and in [[key]] option tokens:\n\n"
            . implode(', ', array_keys(self::knowledge()))
            . "\n\nKEY FUNCTIONS\n\n{$keys}\n\n"
            . "SECONDARY FUNCTIONS AND SHORTCUTS\n\n{$secondary}\n\n"
            . "KEYBOARD COLOUR MEANINGS\n\n{$colours}\n\n"
            . "CORRECT KEY SEQUENCES\n\n{$sequences}\n\n"
            . "Rules that must never be broken:\n"
            . "- Clear the screen with AC before opening a mode menu, and enter the relevant mode first.\n"
            . "- The STAT menu is AC, SHIFT, 1 after STAT mode is active.\n"
            . "- The CMPLX menu is AC, SHIFT, 2 after CMPLX mode is active.\n"
            . "- The BASE menu is AC, SHIFT, 3 after BASE-N mode is active.\n"
            . "- The MATRIX menu is AC, SHIFT, 4 after MATRIX mode is active.\n"
            . "- The VECTOR menu is AC, SHIFT, 5 after VECTOR mode is active; never SHIFT, 4.\n"
            . "- CONST is AC, SHIFT, 7; CONV is AC, SHIFT, 8; CLR is AC, SHIFT, 9.\n"
            . "- OFF is SHIFT + AC. SHIFT + 9 is CLR, not OFF.\n"
            . "- Abs is available outside CMPLX mode through SHIFT + hyp.\n"
            . "- ALPHA + CALC gives the equals sign.\n"
            . "- A fraction is entered as fraction, numerator, replay_down, denominator, equals.\n"
            . "- Use standard_to_decimal (S⇔D) to change a fraction to a decimal or a decimal to a fraction.\n"
            . "- Mixed and improper fraction forms are toggled with SHIFT + fraction, not SHIFT + S⇔D.\n"
            . "- The percentage sign is SHIFT + ( (shift, opened_brackets).\n"
            . "- Negative is the (-) key, not the subtraction key.\n"
            . "- Use opened_brackets and closed_bracket; never write 'brackets'.\n"
            . "- Do not invent key names that are not in the list above.";
    }
}