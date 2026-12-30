<?php

/*
|--------------------------------------------------------------------------
| CalMathics TiME Assessment Instruments
|--------------------------------------------------------------------------
|
| This file is the single source of truth for the teacher pre-training,
| teacher post-training and student paper questionnaires. Forms, validation,
| analysis and reports all read these labels so that the eleven teacher
| competency areas and twenty-five student competency areas never drift.
|
*/

return [

    'version' => '1.0',

    'calculator_models' => [
        'fx-100ms' => 'fx-100MS (ie the type attached to mathematical sets)',
        'fx-991es-plus' => 'fx-991ES/Plus (Ash coloured)',
        'fx-991es-plus-2nd' => 'fx-991ES Plus-2nd Edition (black coloured)',
        'fc-991ex' => 'FC-991EX',
        'phone' => 'The scientific calculator on phones',
        'unknown' => 'I do not know the model.',
        'other' => 'Other.',
    ],

    'teacher' => [

        'sex' => [
            'male' => 'Male',
            'female' => 'Female',
        ],

        'experience_bands' => [
            '1-5' => '1–5 years',
            '6-10' => '6–10 years',
            '11-15' => '11–15 years',
            '16-plus' => '16 years and above',
        ],

        'access_bands' => [
            '0-25' => '0–25%',
            '26-50' => '26–50%',
            '51-75' => '51–75%',
            '76-100' => '76–100%',
        ],

        'wassce_sections' => [
            'objective' => 'Objective section more.',
            'theory' => 'Theory section more.',
            'both' => 'Both equally.',
        ],

        'agreement_scale' => [
            1 => 'Strongly Agree',
            2 => 'Agree',
            3 => 'Uncertain',
            4 => 'Disagree',
            5 => 'Strongly Disagree',
        ],

        'textbook_awareness' => [
            'used' => 'I have used the CalMathics textbook before.',
            'seen' => 'I have only seen or heard about the textbook.',
            'none' => 'I have no knowledge of the CalMathics textbook.',
        ],

        'familiarity_scale' => [
            1 => 'Not familiar',
            2 => 'Slightly familiar',
            3 => 'Moderately familiar',
            4 => 'Familiar',
            5 => 'Very familiar',
        ],

        'short_labels' => [
            1 => 'Calculator error messages',
            2 => 'Curriculum suitability',
            3 => 'Tables of values',
            4 => 'Variables in expressions',
            5 => 'Detecting wrong answers',
            6 => 'Programming concepts',
            7 => 'Variable memories',
            8 => 'Predicting graphs',
            9 => 'Adapting curriculum formulas',
            10 => 'Calculator modes',
            11 => 'Calculator menus',
        ],

        'competencies' => [
            1 => [
                'key' => 'competency_1',
                'label' => 'Understanding calculator error messages such as Stack ERROR, Argument ERROR, Variable ERROR, Syntax ERROR and Math ERROR, and knowing how to recover entries where possible.',
            ],
            2 => [
                'key' => 'competency_2',
                'label' => 'Identifying calculator functions that may not be suitable or applicable to the GES and WAEC Mathematics curriculum.',
            ],
            3 => [
                'key' => 'competency_3',
                'label' => 'Producing a table of values from a function for graph work.',
            ],
            4 => [
                'key' => 'competency_4',
                'label' => 'Using variables to represent lengthy mathematical expressions for faster and more efficient calculations.',
            ],
            5 => [
                'key' => 'competency_5',
                'label' => 'Identifying incorrect answers produced by a calculator, even when the input appears correct.',
            ],
            6 => [
                'key' => 'competency_6',
                'label' => 'Applying programming and coding concepts to solve mathematical problems with the calculator.',
            ],
            7 => [
                'key' => 'competency_7',
                'label' => 'Storing values in calculator variable memories.',
            ],
            8 => [
                'key' => 'competency_8',
                'label' => 'Predicting the nature of mathematical graphs with the calculator before drawing to scale.',
            ],
            9 => [
                'key' => 'competency_9',
                'label' => 'Modifying GES Mathematics curriculum formulas to make them compatible with available calculator functions.',
            ],
            10 => [
                'key' => 'competency_10',
                'label' => 'Navigating calculator modes.',
            ],
            11 => [
                'key' => 'competency_11',
                'label' => 'Navigating calculator menus.',
            ],
        ],

        'training_relevance_scale' => [
            1 => 'Not relevant',
            2 => 'Slightly relevant',
            3 => 'Moderately relevant',
            4 => 'Relevant',
            5 => 'Highly relevant',
        ],

        'training_practical_scale' => [
            1 => 'Not useful',
            2 => 'Slightly useful',
            3 => 'Moderately useful',
            4 => 'Useful',
            5 => 'Very useful',
        ],
    ],

    'student' => [

        'sex' => [
            'male' => 'Male',
            'female' => 'Female',
        ],

        'levels' => [
            'shs1' => 'SHS 1',
            'shs2' => 'SHS 2',
            'shs3' => 'SHS 3',
        ],

        'started_levels' => [
            'shs1' => 'SHS 1',
            'shs2' => 'SHS 2',
            'shs3' => 'SHS 3',
        ],

        'calculator_fates' => [
            'sat_on' => 'Damaged after being sat on.',
            'fallen' => 'Damaged after falling.',
            'water' => 'Damaged by water.',
            'stopped' => 'Suddenly stopped working.',
            'stolen' => 'Stolen.',
            'other' => 'Other.',
        ],

        'wassce_sections' => [
            'objective' => 'Objective section more.',
            'theory' => 'Theory section more.',
            'both' => 'Both equally.',
        ],

        'confidence_scale' => [
            1 => 'Not confident',
            2 => 'Slightly confident',
            3 => 'Moderately confident',
            4 => 'Confident',
            5 => 'Very confident',
        ],

        'short_labels' => [
            1 => 'MODE and SETUP',
            2 => 'Error messages',
            3 => 'Percentages, brackets, memory',
            4 => 'Fractions and mixed numbers',
            5 => 'Decimals, standard form, s.f.',
            6 => 'Logarithms and indices',
            7 => 'Linear equations',
            8 => 'Simultaneous equations',
            9 => 'Quadratic equations',
            10 => 'Number bases',
            11 => 'Functions',
            12 => 'Tables of results',
            13 => 'Mapping',
            14 => 'Statistics',
            15 => 'Coordinate geometry',
            16 => 'Sequence and series',
            17 => 'Trigonometry',
            18 => 'Linear graphs',
            19 => 'Quadratic graphs',
            20 => 'Trigonometric graphs',
            21 => 'Matrices',
            22 => 'Vectors',
            23 => 'Bearing',
            24 => 'Scientific constants',
            25 => 'Unit conversions',
        ],

        'competencies' => [
            1 => ['key' => 'competency_1', 'label' => 'Calculator MODE and SETUP.'],
            2 => ['key' => 'competency_2', 'label' => 'Identifying and correcting error messages.'],
            3 => ['key' => 'competency_3', 'label' => 'Basic operations: percentages, brackets and memory keys.'],
            4 => ['key' => 'competency_4', 'label' => 'Fractions and mixed numbers.'],
            5 => ['key' => 'competency_5', 'label' => 'Decimal places, standard form and significant figures.'],
            6 => ['key' => 'competency_6', 'label' => 'Logarithms and indices.'],
            7 => ['key' => 'competency_7', 'label' => 'Linear equations.'],
            8 => ['key' => 'competency_8', 'label' => 'Simultaneous linear equations.'],
            9 => ['key' => 'competency_9', 'label' => 'Quadratic equations.'],
            10 => ['key' => 'competency_10', 'label' => 'Number bases.'],
            11 => ['key' => 'competency_11', 'label' => 'Functions.'],
            12 => ['key' => 'competency_12', 'label' => 'Generating tables of results.'],
            13 => ['key' => 'competency_13', 'label' => 'Mapping.'],
            14 => ['key' => 'competency_14', 'label' => 'Statistics.'],
            15 => ['key' => 'competency_15', 'label' => 'Coordinate geometry (straight line).'],
            16 => ['key' => 'competency_16', 'label' => 'Sequence and Series (AP and GP).'],
            17 => ['key' => 'competency_17', 'label' => 'Trigonometry.'],
            18 => ['key' => 'competency_18', 'label' => 'Linear graphs.'],
            19 => ['key' => 'competency_19', 'label' => 'Quadratic graphs.'],
            20 => ['key' => 'competency_20', 'label' => 'Trigonometric graphs.'],
            21 => ['key' => 'competency_21', 'label' => 'Matrices.'],
            22 => ['key' => 'competency_22', 'label' => 'Vectors.'],
            23 => ['key' => 'competency_23', 'label' => 'Bearing.'],
            24 => ['key' => 'competency_24', 'label' => 'Scientific constants.'],
            25 => ['key' => 'competency_25', 'label' => 'Unit conversions.'],
        ],
    ],

    'rationale' => [
        'Mathematics remains a major challenge in Ghana\'s educational system, with WASSCE performance raising persistent concerns. A credit pass in the subject is also a key requirement for progression to tertiary education.',
        'Scientific calculators are designed for the international market rather than any specific national curriculum. Consequently, some of their built-in functions and operational procedures do not directly align with Ghana\'s Mathematics curriculum. These functions therefore require contextualisation and targeted instruction to ensure their effective application in teaching and learning within the Ghanaian curriculum.',
        'Unlike many educational technologies, the calculator is affordable, portable and requires no internet connectivity or extensive infrastructure. Yet, gaps in teacher proficiency, student access and misconceptions about calculator use limit its effective integration into Mathematics instruction.',
        'The TiME Programme was therefore implemented to assess and improve teachers\' calculator proficiency, address misconceptions and strengthen technology integration in Mathematics teaching and learning, with the ultimate goal of improving student performance.',
    ],

    'report_styles' => [
        'technical' => 'Technical report (detailed statistics)',
        'non_technical' => 'Non-technical report (plain-language explanation)',
    ],

    'toolkit' => [
        'name' => 'CalMathics Toolkit',
        'recommendation' => 'Where the findings show gaps in calculator access, confidence or classroom practice, the CalMathics Toolkit is recommended as a practical school and classroom support. It should be presented alongside the training follow-up rather than as a substitute for it.',
    ],

    'objectives' => [
        'teacher' => [
            'general' => 'To assess and strengthen teachers\' capacity to integrate scientific calculators into Mathematics teaching to improve students\' Mathematics performance.',
            'specific' => [
                'To determine teachers\' access to, use of and experience with scientific calculators in Mathematics teaching.',
                'To establish teachers\' previous exposure to scientific calculator training and awareness of relevant teaching and learning resources.',
                'To examine teachers\' perceptions of the contribution of scientific calculator proficiency to students\' Mathematics learning and WASSCE performance.',
                'To assess teachers\' attitudes towards scientific calculator integration, including concerns about overdependence and examination malpractice.',
                'To determine teachers\' familiarity with the eleven identified scientific calculator competency areas relevant to the GES Mathematics curriculum.',
                'To examine the relationship between teachers\' years of Mathematics teaching experience and their baseline familiarity with scientific calculator competencies.',
                'To evaluate changes in teachers\' self-reported familiarity and confidence in applying scientific calculator techniques following TiME training.',
                'To assess the relevance and usefulness of the TiME training and identify areas where teachers require further support to integrate scientific calculators into Mathematics instruction.',
            ],
        ],
        'student' => [
            'general' => 'To assess students\' access to, use of and proficiency in scientific calculators to identify gaps affecting Mathematics learning and WASSCE preparation.',
            'specific' => [
                'To determine the extent to which students use scientific calculators during Mathematics lessons.',
                'To examine students\' access to scientific calculators, including ownership, replacement patterns and borrowing experiences.',
                'To assess the types of scientific calculators students intend to use for WASSCE and the reasons for their choices.',
                'To examine students\' perceptions of the usefulness of scientific calculators in the Objective and Theory sections of WASSCE Mathematics.',
                'To assess students\' self-reported familiarity with scientific calculator functions and applications relevant to Mathematics learning.',
                'To determine students\' confidence in using scientific calculator functions beyond basic arithmetic, identifying errors and checking mathematical answers.',
                'To identify challenges affecting students\' access to and effective use of scientific calculators in Mathematics learning.',
            ],
        ],
    ],
];
