<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedCoreMathematics();
        $this->seedFurtherMathematics();
    }

    private function seedCoreMathematics(): void
    {
        $subjectId = DB::table('curriculum_subjects')->updateOrInsert(
            ['slug' => 'core_mathematics'],
            [
                'name' => 'Core Mathematics',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $subjectId = DB::table('curriculum_subjects')
            ->where('slug', 'core_mathematics')
            ->value('id');

        /*
        |--------------------------------------------------------------------------
        | Basic 10
        |--------------------------------------------------------------------------
        */

        $this->seedLevel(
            $subjectId,
            'Basic 10',
            'basic_10',
            [
                'REAL NUMBER SYSTEM' => [
                    'Develop the real number system using the closure property.',
                    'Distinguish between rational and irrational numbers using the conversion of common fractions to decimals and solve related problems.',
                    'Establish the properties of real numbers with respect to commutative, associative, identity, inverse, distributive, etc.',
                    'Determine the properties of subsets (for two-set problems), their vocabulary and operations and use them to solve real-life problems.',
                    'Organise information visually to establish the relationship between and among sets of items (three sets) and apply these to conduct mini surveys in the school community and beyond.',
                    'Establish the relationship between and among three sets, including set equations and de Morgan’s law.',
                ],

                'PROPORTIONAL REASONING' => [
                    'Establish the concept of fractions and investigate the connections between fractions and decimal numbers.',
                    'Establish additive and multiplicative inverses of fractions using multi-purpose model charts.',
                    'Develop models to examine connections between and among fractions, percentages and decimal numbers and make generalisations.',
                ],

                'APPLICATIONS OF EXPRESSIONS, EQUATIONS AND INEQUALITIES' => [
                    'Use numbers, patterns, and variables to formulate mathematical expressions and apply the algebraic order of the four operations to solve problems.',
                    'Factorise algebraic expressions involving quadratic trinomials.',
                    'Recognise perfect squares and apply the idea to solve problems, including the difference of two squares of binomials.',
                    'Analyse and apply operations on simple algebraic fractions involving monomial and binomial denominators and determine the conditions under which an algebraic fraction is zero or undefined.',
                    'Construct and interpret formulae for a given task and apply them to problems involving change of subjects.',
                    'Solve linear equations and inequalities in one variable for a given problem and relate it to real life situations.',
                ],

                'PATTERNS AND RELATIONS' => [
                    'Distinguish between relations and functions using models such as graphs, investigate relationships between two number sets and determine rules for mappings or functions.',
                    'Extend the knowledge of the coordinates of two points to find the gradient and equation of a straight line.',
                    'Recognise and interpret two points on a straight line and use it to find the distance between them.',
                ],

                'SPATIAL SENSE' => [
                    'Draw and describe angles with various measures, including acute, right, straight, obtuse and reflex angles and solve problems on them.',
                    'Solve problems that involve parallel lines, perpendicular lines transversal, and pairs of angles formed between them.',
                    'State and apply the exterior angle theorem of a triangle to solve problems and identify various properties of special triangles.',
                    'Solve problems on Pythagorean theorem by identifying situations that involve right triangles, verify the formula and apply it.',
                    'State and use the properties of quadrilaterals and calculate the sums of interior angles and exterior angles of a polygon.',
                ],

                'MEASUREMENT' => [
                    'Recognise a vector as a quantity with both magnitude and direction, and identify, gather, and interpret information about real-world applications of vectors.',
                    'Represent a vector in two-space geometrically as a directed line segment, with directions expressed in different ways (e.g., 320°, N40°W) and algebraically; then recognise vectors with the same magnitude and direction but different positions as equal vectors.',
                    'Investigate the three basic trigonometric ratios (tangent, sine and cosine) of an acute angle in degrees.',
                    'Find the trigonometric functions of special angles 30 degrees, 45 degrees and 60 degrees, including using the calculator to determine the values of sine, cosine and tangent of angles up to 360 degrees.',
                    'Solve problems using the three primary trigonometric ratios for angles from 0° to 360° in standard position.',
                    'Solve problems that involve identifying and comparing referents for SI and imperial area measurements of regular, composite and irregular 2D shapes, including decimal and fractional measurements and verify the solutions.',
                    'Estimate the perimeter and area of a given regular, composite or irregular 2D shape [kites, parallelogram, rhombus and trapezoids].',
                    'Solve a contextual problem that involves the perimeter and area of a regular, a composite or an irregular 2-D shape [kites, parallelogram, rhombus and trapezoids]',
                    'Determine the volume of prisms and solve everyday life problems on them.',
                ],

                'STATISTICAL REASONING AND ITS APPLICATION IN REAL LIFE' => [
                    'Classify data (primary and secondary) as quantitative (discrete and continuous), qualitative (nominal and ordinal), numerical, categorical, grouped, ungrouped, etc.',
                    'Identify and validate quantitative data collection methods (Survey/Questionnaire, Interviews, Observation, Existing Data, and Probability) and use them to collect everyday-life data.',
                    'Identify and validate qualitative data collection methods (interviews, observations, focus groups, oral histories, online tracking, social media monitoring, etc.) and use them to collect everyday-life data.',
                    'Organise and present data (grouped/ungrouped) using frequency tables, line graphs, pie charts, multiple bar graphs, infographics, etc., including generating 3D graphs/charts with appropriate digital technology (where available) and solving problems on them.',
                    'Analyse (including using appropriate computer applications) and interpret data using descriptive statistics (i.e., measures of central tendency/location and minimum and maximum values) and justify which of the averages best represents the data.',
                    'Use mathematical arguments to support personal choices as well as incorporate the views and perspectives of others to assess and make inferences from data presented in everyday life (including class discussions, school debates, textbooks, school clubs, etc.)',
                    'Develop and execute a project with a team by collecting and analysing data within the school environment and giving useful conclusions and recommendations (including the use of appropriate computer applications, e.g., Excel).',
                ],

                'PROBABILITY/CHANCE' => [
                    'List the elements of the sample space from a simple or compound experiment involving two independent events.',
                    'Determine the probabilities of independent events and express the results as fractions, decimals, percentages and/or ratios.',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Basic 11
        |--------------------------------------------------------------------------
        */

        $this->seedLevel(
            $subjectId,
            'Basic 11',
            'basic_11',
            [
                'REAL NUMBER AND NUMERATION SYSTEM' => [
                    'Carry out operations on surds and rationalize monomial denominators.',
                    'Explain the concepts of indices and logarithms with examples.',
                    'Compose and decompose logarithm laws and properties with exponents and apply the concepts to solve real-life problems.',
                    'Investigate real life problems using laws and properties of indices and logarithms.',
                    'Use mathematical connections to explore the relevance of surds, indices and logarithms and their applications to scientific concepts.',
                    'Investigate the concept and existence of modulo arithmetic in learners’ environment and introduce it as the arithmetic of remainders.',
                    'Model and solve real-life problems involving modular arithmetic.',
                ],

                'PROPORTIONAL REASONING' => [
                    'Explain the concepts ratios and rate as a comparison of quantities.',
                    'Establish the relationships among ratio, rates and proportions.',
                    'Apply the concept of ratios, rates and proportions to solve problems in financial mathematics, health, sports, etc.',
                    'Establish the relevance of ratios, rates and proportions in their day-to-day activities, make generalisations and apply them to solve real-world problems.',
                ],

                'APPLICATIONS OF EXPRESSIONS, EQUATIONS AND INEQUALITIES' => [
                    'Solve simultaneous linear equations involving two variables using the graphical method and interpret them.',
                    'Analyse two linear equations in two variables and solve them using the elimination and substitution methods.',
                    'Analyse, model, and solve word problems of simultaneous linear equations involving numbers, age, etc.',
                ],

                'PATTERNS AND RELATIONS' => [
                    'Explore patterns of a sequence using plane figures and continue with more terms.',
                    'Recognise and find the nth term and the sum of the nth term of an arithmetic progression (AP) or linear sequence.',
                    'Identify geometric progression or exponential sequence and find the algebraic expression for the general term.',
                    'Analyse, model, and solve real-life problems involving financial mathematics.',
                    'Analyse, model, and solve real-life problems involving exponential growth.',
                ],

                'SPATIAL SENSE' => [
                    'Identify and translate an object or point by a translating vector and describe the image.',
                    'Identify and explain the reflection of an object in a mirror line and describe the image points of shapes in a reflection.',
                    'Identify shapes with rotational symmetry and show the image of an object (or point) after a rotation about the origin (or point).',
                    'Carry out an enlargement of a plane shape given a scale factor.',
                ],

                'MEASUREMENT' => [
                    'Perform addition, subtraction, and scalar multiplication on vectors represented as directed line segments in two-space and in Cartesian form in two and three-space.',
                    'Determine the properties (commutative, associative, distributive, etc.) of the operations on vectors through investigation with and without technology.',
                    'Solve problems involving the addition, subtraction, and scalar multiplication of vectors, including problems arising from real-world applications.',
                    'Determine the inverse of trigonometric ratios (graphs excluded) and talk about their applications in the fields of astronomy, engineering, physics, geometry and navigation.',
                    'Solve real-life problems involving angles of elevation and depression and identify everyday life situations of these concepts.',
                    'Solve problems that involve SI and imperial units in surface area measurements and verify the solutions.',
                    'Solve problems that involve SI and imperial units in volume and capacity measurements.',
                    'Solve real world problems that involve the volume/capacity of a 3-D object.',
                ],

                'STATISTICAL REASONING AND ITS APPLICATION IN REAL LIFE' => [
                    'Design a data collection instrument (questionnaire, interview guide, checklist, observation guide, etc.) by employing a feasible digital technology (where available) and using it to collect real-life data.',
                    'Evaluate a given set of data and/or its instrument by identifying potential problems related to bias, use of language, gender, ethics, cost, time, privacy, cultural sensitivity, etc.',
                    'Organise and present data (grouped/ungrouped) by means of the ogive, waffle diagrams, box and whisker plots, etc., including generating 3D graphs and solving and/or posing problems.',
                    'Analyse and interpret data using measures of dispersion and justify which of these measures best suits the data.',
                    'Develop and implement a project plan for the collection, analysis and interpretation of data with useful conclusions and recommendations (including use of appropriate computer applications, e.g., Excel) within and beyond school.',
                    'Present a project report including PowerPoint, infographics, etc. and publish it in school magazines, newspapers (Junior Graphic), local radio and TV stations, social media platforms, etc.',
                ],

                'PROBABILITY/CHANCE' => [
                    'List elements of sample space from simple/compound experiment involving two dependent events.',
                    'Solve everyday life problems involving probability of two independent events.',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Basic 12
        |--------------------------------------------------------------------------
        */

        $this->seedLevel(
            $subjectId,
            'Basic 12',
            'basic_12',
            [
                'PROPORTIONAL REASONING' => [
                    'Investigate to establish differences between variables in situational growth (symbolic logic) and apply it to real world situations.',
                    'Make intelligent guessing to establish valid arguments and draw logical conclusions.',
                    'Use proportional reasoning to investigate various types of variation (direct and inverse) and extend to generalisations.',
                    'Use proportional reasoning to investigate joint and partial variation and extend to generalisations.',
                    'Carry out mini real-life investigations to solve problems involving logical reasoning within local community.',
                ],

                'PATTERNS AND RELATIONS' => [
                    'Identify and solve quadratic equations.',
                    'Solve quadratic equations graphically and find maximum/minimum points of quadratic graphs.',
                    'Identify/explain axis of symmetry, write its equation and solve linear and quadratic equations simultaneously using graphs.',
                    'Use quadratic graphs to solve related equations and solve real-life problems to find ranges of x for y increasing/decreasing and positive/negative.',
                ],

                'SPATIAL SENSE' => [
                    'Identify parts of circle and draw circles for given radii and through points.',
                    'Discuss circle theorems by identifying statements, proofs, examples, applications.',
                    'Identify tangent as perpendicular to radius at point of contact and verify Alternate Segment Theorem.',
                    'Verify tangents from external point to same circle are equal measured from contact points.',
                    'Recall construction of angles 75°, 105°, 135°, 150°.',
                    'Construct triangle or quadrilateral under given conditions.',
                    'Construct a particular locus for a given condition.',
                ],

                'MEASUREMENT' => [
                    'Draw graphs of given trigonometric functions and use them to solve related problems.',
                    'Use trigonometric graphs to determine equations.',
                ],

                'STATISTICAL REASONING AND ITS APPLICATION IN REAL LIFE' => [
                    'Establish simple mathematical relationships between two variables in observational/experimental context; scatter graphs; solve/pose problems.',
                    'Collect data from experimental study with treatment/non-treatment control groups; scatter graphs; find relationship between variables.',
                    'Compare quality of datasets using prior data analysis skills.',
                    'Discuss data information published in local/international media platforms; make useful inferences, conclusions, explain phenomena.',
                ],

                'PROBABILITY/CHANCE' => [
                    'Identify examples from print/electronic media where probability is used and explain influence on individual decisions.',
                    'Solve everyday life problems involving probability of two dependent and independent events, including addition and multiplication laws.',
                ],
            ]
        );
        
    /*
|--------------------------------------------------------------------------
| Pre-SHS
|--------------------------------------------------------------------------
*/

    $this->seedLevel(
        $subjectId,
        'Pre-SHS',
        'pre_shs',
        [
            'REAL NUMBER SYSTEM' => [
                'Develop the real number system using the closure property.',
                'Distinguish between rational and irrational numbers using the conversion of common fractions to decimals and solve related problems.',
                'Establish the properties of real numbers with respect to commutative, associative, identity, inverse, distributive, etc.',
            ],

            'PROPORTIONAL REASONING' => [
                'Establish the concept of fractions and investigate the connections between fractions and decimal numbers.',
                'Establish additive and multiplicative inverses of fractions using multi-purpose model charts.',
                'Develop models to examine connections between and among fractions, percentages and decimal numbers and make generalisations.',
            ],

            'APPLICATIONS OF EXPRESSIONS, EQUATIONS AND INEQUALITIES' => [
                'Use numbers, patterns, and variables to formulate mathematical expressions and apply the algebraic order of the four operations to solve problems.',
                'Factorise algebraic expressions involving quadratic trinomials.',
                'Recognise perfect squares and apply the idea to solve problems, including the difference of two squares of binomials.',
                'Analyse and apply operations on simple algebraic fractions involving monomial and binomial denominators and determine the conditions under which an algebraic fraction is zero or undefined.',
                'Construct and interpret formulae for a given task and apply them to problems involving change of subjects.',
                'Solve linear equations and inequalities in one variable for a given problem and relate it to real life situations.',
            ],

            'PATTERNS AND RELATIONS' => [
                'Distinguish between relations and functions using models such as graphs, investigate relationships between two number sets and determine rules for mappings or functions.',
                'Extend the knowledge of the coordinates of two points to find the gradient and equation of a straight line.',
                'Recognise and interpret two points on a straight line and use it to find the distance between them.',
            ],

            'SPATIAL SENSE' => [
                'Draw and describe angles with various measures, including acute, right, straight, obtuse and reflex angles and solve problems on them.',
                'Solve problems that involve parallel lines, perpendicular lines transversal, and pairs of angles formed between them.',
                'State and apply the exterior angle theorem of a triangle to solve problems and identify various properties of special triangles.',
                'Solve problems on Pythagorean theorem by identifying situations that involve right triangles, verify the formula and apply it.',
                'State and use the properties of quadrilaterals and calculate the sums of interior angles and exterior angles of a polygon.',
            ],

            'MEASUREMENT' => [
                'Recognise a vector as a quantity with both magnitude and direction, and identify, gather, and interpret information about real-world applications of vectors.',
                'Investigate the three basic trigonometric ratios (tangent, sine and cosine) of an acute angle in degrees.',
                'Find the trigonometric functions of special angles 30 degrees, 45 degrees and 60 degrees, including using the calculator to determine the values of sine, cosine and tangent of angles up to 360 degrees.',
                'Solve problems using the three primary trigonometric ratios for angles from 0° to 360° in standard position.',
                'Solve problems that involve identifying and comparing referents for SI and imperial area measurements of regular, composite and irregular 2D shapes.',
                'Estimate the perimeter and area of a given regular, composite or irregular 2D shape.',
                'Determine the volume of prisms and solve everyday life problems on them.',
            ],

            'STATISTICAL REASONING AND ITS APPLICATION IN REAL LIFE' => [
                'Classify data (primary and secondary) as quantitative (discrete and continuous), qualitative (nominal and ordinal), numerical, categorical, grouped, ungrouped, etc.',
                'Organise and present data using frequency tables, line graphs, pie charts, multiple bar graphs, infographics, etc.',
                'Analyse and interpret data using descriptive statistics, including measures of central tendency and minimum and maximum values.',
            ],

            'PROBABILITY/CHANCE' => [
                'List the elements of the sample space from a simple or compound experiment involving two independent events.',
                'Determine the probabilities of independent events and express the results as fractions, decimals, percentages and/or ratios.',
            ],

            'CALCULATOR READINESS' => [
                'Use brackets correctly when entering mathematical expressions into a scientific calculator.',
                'Apply the order of operations when solving mathematical expressions.',
                'Enter fractions and mixed numbers correctly into a scientific calculator.',
                'Use powers and roots correctly when solving mathematical problems.',
                'Use standard form and scientific notation on a scientific calculator.',
                'Use basic trigonometric functions and understand degree mode.',
                'Use the Ans function appropriately when continuing calculations.',
                'Enter and work with negative numbers correctly.',
                'Check calculator results for reasonableness instead of accepting every displayed answer blindly.',
                'Recognise situations where a calculator should not replace mathematical reasoning or essential working.',
            ],

            'ALGEBRA READINESS' => [
                'Simplify algebraic expressions.',
                'Substitute values into algebraic expressions and formulae.',
                'Expand brackets and simplify the resulting expressions.',
                'Factorise simple algebraic expressions.',
                'Solve linear equations in one variable.',
                'Change the subject of a formula.',
                'Work with simple algebraic fractions.',
                'Apply basic laws of indices.',
            ],

            'MATHEMATICAL LANGUAGE' => [
                'Understand and correctly use mathematical instruction words such as evaluate, simplify, solve, factorise, hence, deduce, show that, determine, estimate, calculate, prove and interpret.',
                'Distinguish between instruction words that require calculation, explanation, proof, interpretation or deduction.',
            ],

            'EXAMINATION SKILLS' => [
                'Read the whole mathematical question carefully before beginning a solution.',
                'Show essential mathematical working even when a calculator is used.',
                'Avoid relying entirely on calculator output when mathematical reasoning or working is required.',
                'Include appropriate units in answers where required.',
                'Follow required accuracy, significant figures and decimal-place instructions.',
                'Check signs, decimal places and calculator entries before accepting an answer.',
                'Check whether a calculator answer is reasonable in relation to the original problem.',
                'Recognise that a calculator answer may not by itself constitute a complete mathematical solution.',
            ],

            'PROBLEM-SOLVING SKILLS' => [
                'Identify the information given in a mathematical problem and determine what is required.',
                'Select an appropriate mathematical method for solving a problem.',
                'Estimate an answer before carrying out detailed calculations.',
                'Carry out calculations accurately and logically.',
                'Check the solution using another method or by considering whether the result is reasonable.',
                'Interpret the final mathematical answer in the context of the problem.',
            ],
        ]
    );

    }

    
    private function seedFurtherMathematics(): void
    {
        $subjectId = DB::table('curriculum_subjects')->updateOrInsert(
            ['slug' => 'further_mathematics'],
            [
                'name' => 'Further Mathematics',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $subjectId = DB::table('curriculum_subjects')
            ->where('slug', 'further_mathematics')
            ->value('id');

        /*
        |--------------------------------------------------------------------------
        | Basic 10 Further Mathematics
        |--------------------------------------------------------------------------
        */

        $this->seedLevel(
            $subjectId,
            'Basic 10',
            'basic_10',
            [
                'NUMBER AND ALGEBRAIC PATTERNS' => [
                    'Explain binary operations and apply that knowledge in solving related problems.',
                    'Describe and interpret the characteristics of commutative, associative, distributive and closure properties of binary operations.',
                    'Determine the identity element and use it to find the inverse of a given element.',
                    'Establish the properties of operations on set, including commutative, associative, and distributive, sets algebra and apply them to solve problems.',
                    'Expand binomial expressions for positive integer indices using Pascal’s triangle.',
                    'Investigate the properties of surds and perform basic arithmetic operations on surds, including rationalisation.',
                    'Rationalise surds with binomial denominators.',
                    'Recollect the initial laws of indices and establish other laws for negative powers and roots.',
                    'Recognise the relationship between surds and indices and apply laws of indices to simplify expressions.',
                    'Pose and solve simple equations involving indices.',
                    'Establish the relationship between indices and logarithms and use the properties of logarithms to solve related problems in one base.',
                ],

                'APPLICATIONS OF ALGEBRA' => [
                    'Recognise sequences in mathematics as an enumerated collection of objects in which repetitions are allowed and classify sequences into linear or exponential.',
                    'Find the nth term of linear and exponential sequences.',
                    'Identify Relations and Functions and describe their differences.',
                    'Use function notation to evaluate functions for inputs in their domain and outputs in the co-domain.',
                    'Establish, describe and determine bijective functions and composite functions.',
                    'Find the inverse of simple functions.',
                    'Determine the composite of two given functions.',
                    'Recognise and use appropriate algebraic notation properties of linear and non-linear functions and solve them simultaneously.',
                    'Recognise linear equations in two variables and draw their graphs manually using appropriate technology. Find the area enclosed by the two graphs.',
                    'Solve up to three systems of linear equations simultaneously by algebraic manipulations.',
                    'Recognise and model statements into linear mathematical equations and solve them simultaneously.',
                    'Describe polynomial functions and perform the basic arithmetic operations on them.',
                    'Use the method of completing the square to transform any quadratic equation that has the same solutions and explain how the quadratic formula is derived from this form.',
                    'Use the remainder and factor theorems to find the factors and remainders of a polynomial of degree not greater than 4.',
                    'Draw the graph of a polynomial function with degrees up to 3 by hand and by using technology where appropriate.',
                    'Recognise a rational function and determine the domain and range.',
                    'Carry out the basic arithmetic operations on rational functions.',
                    'Apply partial fraction decomposition up to factors with exponents and irreducible quadratic factors.',
                    'Recognise a matrix (including types of matrices) and state its order.',
                    'Add and subtract matrices (2x2 matrix) and multiply a matrix by a scalar and a matrix by a matrix (2x2 matrices).',
                ],

                'SPATIAL SENSE' => [
                    'Describe the properties of lines, including parallel, perpendicular and midpoints.',
                    'Predict the midpoint of a line segment given two points and find the generalisation of the midpoint of a line segment.',
                    'Apply the knowledge of ratio to divide a line segment in a given ratio either internally or externally.',
                    'Recall the formula for finding the gradient of a line and apply it to find the equation of a straight line in various forms.',
                    'Use standard algebraic manipulations to find the equation of parallel and perpendicular lines, including the equation of the perpendicular bisector of a line.',
                    'Deduce the shortest distance between a point and a line and use the knowledge of intercepts and right-angled triangles to find the perpendicular distance from an external point to a line.',
                    'Determine the acute angles between two intersecting lines with the aid of technological tools.',
                    'Apply knowledge of gradient and the tangent function to find the Acute angle between two intersecting lines.',
                    'Recognise and explain various forms of vectors and apply the knowledge to find unit vectors.',
                    'Perform algebraic and graphical operations (addition, subtraction, scalar multiplication) and their geometrical interpretation.',
                    'Determine the resultant of vectors using triangle and parallelogram laws of addition.',
                ],

                'MEASUREMENT OF TRIANGLES' => [
                    'Recall basic trigonometric ratios and use the knowledge to solve problems relating to triangles.',
                    'Use special triangles and the unit circle to determine the geometrical and functional values of trigonometric ratios, including special angles.',
                    'Determine radian measure and apply the knowledge to solve practical problems of arc length.',
                    'Identify the coordinates of the quadrantal angles in a unit circle and use them to find the trigonometric values of quadrantal angles.',
                ],

                'PRINCIPLES OF CALCULUS' => [
                    'Describe and interpret the meaning of the limit of a function through graphical and algebraic approaches.',
                    'Classify left-hand and right-hand limits algebraically and with the aid of technology where available.',
                    'Distinguish between continuous and discontinuous functions near an input value on its domain.',
                    'Use the limits of a function to find its derivative.',
                    'Use technology or other appropriate means to investigate the rate of change of a function with respect to its variable.',
                    'Generalise the behaviour of a moving object along a path or curve.',
                ],

                'APPLICATIONS OF CALCULUS' => [
                    'Use knowledge of differentiation to determine the equation of tangents and normal to curves at a given point.',
                    'Apply differentiation to find the rate of change.',
                ],

                'ORGANISING, REPRESENTING AND INTERPRETING DATA' => [
                    'Identify and present appropriate ways of collecting and representing data.',
                    'Categorise data and determine which scale of measurement describes the data.',
                    'Organise data into appropriate frequency distribution tables manually, and with Microsoft Excel.',
                    'Present data using appropriate graphs by hand and/or by technology and justify why a particular representation is more suitable than others for a given situation.',
                    'Present grouped data using appropriate graphs by hand and/or by appropriate technology and justify why a particular representation is more suitable than others for a given situation.',
                    'Compare various statistical representations and justify why a particular representation is more suitable than others for a given situation.',
                    'Calculate measures of central tendencies (mode, mean and median) for a given data by formulas or other techniques and establish which is appropriate to report on a given data.',
                    'Work out simple measures of dispersion (range, quartile and inter-quartile, etc.) for raw data and interpret them in context.',
                ],

                'MAKING PREDICTIONS WITH DATA' => [
                    'Use the fundamental counting principle to identify and determine the number of ways an event can occur.',
                    'Discuss the concepts of permutation and combination and use them to solve real life problems.',
                    'Distinguish between the concepts of permutation and combination and establish the relationship between them.',
                    'Simplify permutation and combination expressions and solve related problems.',
                    'Recall the basic terminologies such as experiment, events, outcome, trial, sample space, etc. as used in the context of probability and give examples.',
                    'Work collaboratively on an experiment (e.g. tossing of coins or dice) to determine the relative frequencies of events and interpret them.',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Basic 11 Further Mathematics
        |--------------------------------------------------------------------------
        */

        $this->seedLevel(
            $subjectId,
            'Basic 11',
            'basic_11',
            [
                'APPLICATION OF ALGEBRA' => [
                    'Establish De Morgan’s laws of set theory and use it to solve related problems.',
                    'Describe set theory as a foundation for many subfields of mathematics, and create and model set problems in areas pertaining to industry, commerce, sports, etc.',
                    'Use the expansion for (1-x)^n or (1+x)^n to approximate exponential numbers.',
                    'Generate the terms of a recurrence sequence and find an explicit formula for the sum of the sequence.',
                    'Use recursive and explicit formulae of sequences to model situations and translate between the two forms.',
                    'Determine the arithmetic and geometric means of linear and exponential sequences and apply linear and exponential sequences to solve real life problems.',
                    'Review indices and apply the idea to create and solve real life problems involving indices.',
                    'Use the properties of logarithms and indices to solve equations involving logarithms, including changing the base.',
                    'Draw graphs of logarithmic functions using appropriate technology and by hand, and interpret them.',
                    'Describe processes of solving quadratic equations by graphical method, factorisation, and inspection.',
                    'Solve quadratic inequalities involving real life problems.',
                    'Use a graphical approach to solve simultaneous linear inequalities.',
                    'Predict and identify the region representing the solution to systems of linear inequality.',
                    'Determine the maximum/minimum values within given constraints.',
                    'Solve real life problems involving linear inequalities.',
                    'Find the factors and zeros of a polynomial function using conventional and personal strategy.',
                    'Recall the processes of finding the domain, range, zero of a rational function and state when it is undefined.',
                    'Resolve rational functions into partial fractions, specifically quadratic denominators and improper rational functions.',
                    'Distinguish between singular and non-singular square matrices (2 x 2 and 3 x 3) and evaluate determinants.',
                    'Multiply an m x n matrix by an n x 1 matrix.',
                    'Transform systems of linear equations into a Matrix form and state the matrix representing a linear transformation.',
                    'Find the inverse of a matrix using linear transformation.',
                    'Model and solve problems based on real life situations using matrices.',
                    'Form statements including negation statements and comment on them.',
                    'Draw implications from given statements and their converses.',
                    'Identify and construct compound statements and form simple statements using the connectives.',
                    'Use conjunction, disjunctions, implications and negations to construct truth tables of compound statements.',
                    'Find the equation of the image of a line under a linear transformation.',
                    'Use linear transformation to determine image and object points.',
                    'Find the composition of linear transformations.',
                    'Apply linear transformation in finding translation, reflections, rotations and enlargement of points and plane figures.',
                ],

                'SPATIAL SENSE' => [
                    'Explore the equation of a circle and its properties using technological tools.',
                    'Apply knowledge of the distance between two points and the Pythagoras theorem to describe a circle in algebraic form.',
                    'Apply knowledge of properties of lines to derive the equations of a circle, a tangent and normal to a circle.',
                    'Deduce relations of various loci under given conditions.',
                    'Apply operations of vectors to solve simple geometric problems, including the position vector of a point that divides a vector internally and externally in a given ratio.',
                    'Derive the rule for scalar (dot) product and use it to solve problems relating to angles between two vectors.',
                    'Use vectors to establish the sine and cosine rules and solve problems involving areas of polygons.',
                ],

                'MEASUREMENT OF TRIANGLES' => [
                    'Prove and apply compound angles to derive identities for multiple angles and half angles.',
                    'Derive the sine and cosine rules and apply them to solve problems.',
                    'Use correct algebraic techniques to isolate trigonometric functions and find the values for the angle that makes the equation true.',
                ],

                'PRINCIPLES OF CALCULUS' => [
                    'Identify the rules of differentiation.',
                    'Apply the product and quotient rules to differentiate functions.',
                    'Find derivatives of functions and relations that are not functions using implicit differentiation.',
                    'Identify and apply techniques of differentiation to solve problems involving transcendental functions.',
                    'Generalise the behaviour with respect to the slope of a moving object along a curve.',
                    'Distinguish between partitioning an interval for a given step size and the number of subintervals.',
                    'Partition intervals for a given step size or number of sub-intervals and find area under curves through graphics.',
                    'Identify and write definite integral notation and its connection to limits of partial sums of areas.',
                    'Identify integration as a reverse process of differentiation.',
                    'Compare and judge the effect of reduction in step size and increase in number of subintervals on area under a curve.',
                ],

                'APPLICATIONS OF CALCULUS' => [
                    'Find maximum and minimum values and points of a function, sketch the functions and solve real life problems.',
                    'Use the second derivative of a function to classify maximum, minimum and saddle point of that function and perform curve sketching.',
                ],

                'ORGANISING, REPRESENTING AND INTERPRETING DATA' => [
                    'Undertake research to gather data using appropriate tools.',
                    'Perform analysis on a data set using appropriate techniques and tools and interpret findings.',
                ],

                'MAKING PREDICTIONS WITH DATA' => [
                    'Use De Morgan’s law in set theory to establish the addition and multiplication laws of probability and apply them to solve real life problems.',
                    'Investigate the axioms of probability: for any event A, 0 ≤ P(A) ≤ 1.',
                    'Create and solve problems using the axioms and laws of probability.',
                    'Describe the number of ways objects can be arranged using fundamental counting principles.',
                    'Solve real life problems involving permutations.',
                    'Model and solve real life problems involving combination.',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Basic 12 Further Mathematics
        |--------------------------------------------------------------------------
        */

        $this->seedLevel(
            $subjectId,
            'Basic 12',
            'basic_12',
            [
                'SPATIAL REASONING' => [
                    'Describe the shape of the graphs of quadratic functions.',
                    'Explore the graphs of quadratic functions with different parameters using technological tools such as GeoGebra or by hand.',
                    'Explore and describe the features of a parabola (focus, directrix, axis of symmetry and vertex) and relate it to real life.',
                    'Describe a given locus as a parabola.',
                    'Apply the formula for distance between two points to find the general equation of a parabola.',
                    'Deduce the directrix and focus from a parabolic equation and vice versa.',
                    'Describe the appropriate orientation of the parabola to the given equation.',
                    'Use directrix and focus to sketch a parabola.',
                    'Describe the equation of lines and derivatives of functions.',
                    'Determine the equations of tangent and normal to a parabola.',
                    'Find the point of intersection for a line and a parabola.',
                ],

                'MEASURING TRIANGLES' => [
                    'Sketch basic trigonometric graphs by hand and/or by technological tools and analyse their properties in the unit circle.',
                    'Identify the maximum and minimum values of trigonometric graphs.',
                    'Review compound identities.',
                    'Use knowledge in compound angles to derive harmonic identities and find the maximum and minimum values of a trigonometric function.',
                ],

                'PRINCIPLE OF CALCULUS' => [
                    'Identify and apply the integration rules to evaluate integrals.',
                    'Identify and apply appropriate techniques for integration of a function.',
                    'Identify and apply appropriate techniques of integration to solve transcendental functions.',
                    'Solve problems involving integrals with no exact antiderivative using the Trapezium Rule.',
                ],

                'APPLICATION OF CALCULUS' => [
                    'Find the area under a constant function, curves and distinguish between total, net and signed area.',
                    'Find the area between two curves.',
                    'Find the volume of a solid formed after rotation about horizontal or vertical axis.',
                ],

                'ORGANISING AND REPRESENTING AND INTERPRETING DATA' => [
                    'Distinguish between univariate and bivariate data and give examples and explain the concept of correlation.',
                    'Construct a scatter plot using given data sets and use it to describe the relationship between two variables.',
                    'Analyse and describe visual data in a scatter plot by interpreting the relationship between given bivariate data sets.',
                    'Describe the Spearman’s Rank correlation coefficient and interpret the results within a given situation.',
                    'Describe the concept of regression and distinguish between correlation and regression, and describe situations that call for the use of regression.',
                    'Fit a linear function to a given data and use the line of best fit to solve problems in the context of the data.',
                ],

                'MAKING PREDICTIONS WITH DATA' => [
                    'Explain the concepts that give rise to conditional probabilities.',
                    'Describe the probability of two equally likely events occurring from given experiments.',
                    'Model and solve real life problems involving conditional probabilities.',
                    'Model and solve real life problems involving binomial probability.',
                    'Model and solve real life problems involving permutation and combination.',
                    'Determine areas in business, commerce, industry, etc. where permutations and combinations can be applied to improve systems.',
                ],
            ]
        );
    }        

    private function seedLevel(
        int $subjectId,
        string $levelName,
        string $levelSlug,
        array $strands
    ): void {
        DB::table('curriculum_levels')->updateOrInsert(
            [
                'curriculum_subject_id' => $subjectId,
                'slug' => $levelSlug,
            ],
            [
                'name' => $levelName,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $levelId = DB::table('curriculum_levels')
            ->where('curriculum_subject_id', $subjectId)
            ->where('slug', $levelSlug)
            ->value('id');

        $strandOrder = 1;

        foreach ($strands as $strandName => $contents) {
            DB::table('curriculum_strands')->updateOrInsert(
                [
                    'curriculum_level_id' => $levelId,
                    'slug' => Str::slug($strandName),
                ],
                [
                    'name' => $strandName,
                    'sort_order' => $strandOrder,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $strandId = DB::table('curriculum_strands')
                ->where('curriculum_level_id', $levelId)
                ->where('slug', Str::slug($strandName))
                ->value('id');

            $contentOrder = 1;

            foreach ($contents as $content) {
                DB::table('curriculum_contents')->updateOrInsert(
                    [
                        'curriculum_strand_id' => $strandId,
                        'content' => $content,
                    ],
                    [
                        'sort_order' => $contentOrder,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $contentOrder++;
            }

            $strandOrder++;
        }
    }
}