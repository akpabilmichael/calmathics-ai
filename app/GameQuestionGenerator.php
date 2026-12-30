<?php

namespace App;

use App\Services\Anthropic;
use App\Support\CalculatorButtons;
use Illuminate\Support\Facades\DB;

class GameQuestionGenerator
{
    /*
    |--------------------------------------------------------------------------
    | GENERATE GAME QUESTION BATCH
    |--------------------------------------------------------------------------
    |
    | Generates questions for any CalMathics game using the curriculum
    | database as the source of truth.
    |
    */

    public function generateBatch(
        string $game = 'calculator_detective',
        string $subject = 'core_mathematics',
        string $classLevel = 'basic_12',
        string $difficulty = 'easy',
        int $count = 10
    ): array {
        $gameName = $this->gameName($game);
        $subjectName = $this->subjectName($subject);
        $className = $this->className($classLevel);
        $difficultyName = $this->difficultyName($difficulty);

        /*
        |--------------------------------------------------------------------------
        | GET CURRICULUM CONTENT
        |--------------------------------------------------------------------------
        */

        $curriculumContents = $this->getCurriculumContents(
            $subject,
            $classLevel
        );

        if ($curriculumContents->isEmpty()) {
            throw new \Exception(
                $this->missingCurriculumMessage(
                    $subject,
                    $classLevel,
                    $subjectName,
                    $className
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PREPARE CURRICULUM GUIDANCE
        |--------------------------------------------------------------------------
        */

        $curriculumGuidance = $curriculumContents
            ->map(function ($item) {
                return "CURRICULUM_CONTENT_ID: {$item->id}\n"
                    . "STRAND: {$item->strand_name}\n"
                    . "CONTENT: {$item->content}";
            })
            ->implode("\n\n");

        /*
        |--------------------------------------------------------------------------
        | GENERATE PROMPT
        |--------------------------------------------------------------------------
        */

        $gameSpecific = '';
        if ($game === 'chief_examiner') {
            $gameSpecific = <<<SPEC


CHIEF EXAMINER FOCUS AREAS

Generate exactly {$count} questions split across these areas:
1. Awarding Marks
2. Working and Presentation
3. Calculator Use
4. Examination Instructions and Rules
5. Identifying Errors in Solutions

Aim for equal distribution (2 questions per area) across the 10 questions. For each question:
- Present a short, realistic examination situation for Ghanaian SHS/WASSCE students.
- Focus on examiner judgment (e.g. "How many marks would be awarded?", "Which step loses marks?", "Is this presentation acceptable?", "Which error was made?").
- Test judgment, not rote recall.
- Keep scenarios concise - avoid long paragraphs.
- Give exactly four answer options with exactly one correct answer.
- Provide a short, clear explanation.
- Link to relevant curriculum content where applicable using the supplied curriculum_content_id.
- Prefer practical marking decisions over abstract theory.
- Do not write full exam papers - write short marking cases.

SPEC;
        }

        if ($game === 'calculator_keyboard') {
            $gameSpecific = <<<SPEC


CALCULATOR KEYBOARD FOCUS AREAS

Generate exactly {$count} questions split across these three areas:

1. Key function (about 4 questions)
   - Show one key and ask what it does.
   - Cover both primary functions and SHIFT (secondary) functions.
   - Include at least two primary-function questions and at least two
     SHIFT-function questions.
   - Put the key being asked about in button_sequence as a single entry.
   - Example: "What does this key do on its own?" with button_sequence ["shift"].

2. Key combination for a short function (about 3 questions)
   - Show or name a short function or symbol and ask which keys produce it.
   - Example: the percentage sign % is produced by SHIFT then (.
   - Every option must be a [[key]] token sequence, for example "[[shift]] [[opened_brackets]]".
   - Never write a sequence as plain words in the options.
   - Return an empty button_sequence so the correct sequence is not revealed
     above the options.

3. Keyboard colour meanings (about 3 questions)
   - Ask what the red, orange, blue or violet key markings mean.
   - Use only the colour meanings supplied below.
   - These questions do not need a key image, so return an empty button_sequence.

Keep every question short and concrete. Test recognition and correct procedure, not trivia.

SPEC;
        }

        $prompt = <<<PROMPT
Generate exactly {$count} high-quality questions for the CalMathics educational game.

GAME:
{$gameName}

SUBJECT:
{$subjectName}

CLASS LEVEL:
{$className}

DIFFICULTY:
{$difficultyName}

CURRICULUM SOURCE

The curriculum content below is the ONLY curriculum source you may use.

Do not introduce topics outside the supplied curriculum.

Use a broad and balanced mixture of the available strands.
Do not concentrate on only one or two strands.
Each question must be based on one supplied curriculum content item.

{$curriculumGuidance}

GAME PURPOSE

{$this->gamePurpose($game)}
{$gameSpecific}

QUESTION QUALITY

Every question must:

1. Have exactly four answer options.
2. Have exactly one correct answer.
3. Have an unambiguous correct answer.
4. Suit the selected class level and difficulty.
5. Test understanding, not random memorisation.
6. Include a short, clear explanation.
7. Avoid repetitive questions with only numbers changed.
8. Avoid unnecessary wording and trick questions.

REAL STUDENT SCENARIOS

Use realistic student names in questions whenever a question involves
a student's calculation, calculator procedure, answer, mistake,
decision, working, or mathematical reasoning.

For Calculator Detective especially, many questions should present
the player with something a named student did and ask the player to
investigate whether it was correct or identify the mistake.

For example:

"Akosua entered ... into her scientific calculator."

"Abdul obtained ... when solving the problem."

"Kwame says the correct calculator procedure is ..."

"Fati changed her calculator setting before evaluating ..."

Use varied Ghanaian names naturally.

Use names from different Ghanaian cultural backgrounds across the
question batch.

Do not repeatedly use the same names.

Do not force a person's name into a question where a student scenario
would sound unnatural.

The names are fictional classroom characters. Do not use famous
people or public figures.

ANSWER OPTIONS

Do not depend on the order of the answer options to determine difficulty.

The application will independently randomise where the correct answer
appears among A, B, C and D.

Make all distractors mathematically plausible but clearly incorrect.

MATHEMATICAL DISPLAY

Use valid LaTeX for mathematical expressions.

Use inline LaTeX only when the mathematical expression is short and
naturally belongs inside a sentence.

Use display LaTeX when a mathematical expression is important,
multi-step, contains a fraction, contains a root, contains a complex
equation, or should be clearly visible to the student.

Examples of display mathematics:

\\[
\\frac{5}{12}
\\]

\\[
\\frac{3x+2}{5}=7
\\]

\\[
\\sqrt{25}=5
\\]

\\[
x^2+5x+6=0
\\]

For fractions specifically, prefer display LaTeX when the fraction is
being explained, calculated, compared, or presented as the main
mathematical result.

For example, instead of writing:

"The answer is \\(\\frac{5}{12}\\)."

prefer:

"The answer is:

\\[
\\frac{5}{12}
\\]"

Keep ordinary explanatory text as normal text.

Do not use Markdown formatting.

Ensure every LaTeX delimiter is properly opened and closed.

DIFFICULTY

Beginner: Basic understanding and straightforward application.

Master: Stronger understanding and correct application.

Grandmaster: More demanding reasoning, multiple steps, error detection,
or WASSCE-style application.

CALCULATOR

When appropriate, refer to the device as "991ES Plus scientific calculator"
or "scientific calculator".

Never mention the calculator manufacturer.

{$this->calculatorKnowledge()}

SEQUENCE ANSWER OPTIONS

When a question asks which keys or sequence a student should press:

- Write every answer option as a token sequence, using the canonical key
  names inside double square brackets.
- Put one space between tokens.
- Example option: "[[shift]] [[opened_brackets]]"
- Example option: "[[fraction]] [[1]] [[replay_down]] [[2]] [[equals]]"
- The correct_answer must exactly match the correct option string, including
  the [[ ]] tokens.
- If the question asks the student to choose the right sequence from the
  options, return an empty button_sequence. The correct option already
  displays the keys, and showing them above the options would reveal the
  answer.
- For other calculator procedure questions where showing the keys helps,
  return the correct sequence in button_sequence as well.
- Do not describe a sequence in words when tokens can show the real keys.

If a button sequence is not relevant, return an empty array.

CURRICULUM CONTENT ID

Every question must include the exact curriculum_content_id of the
curriculum item on which it is based.

Use only IDs provided in the curriculum source. Never invent an ID.

OUTPUT FORMAT

Return only valid JSON, without Markdown fences or additional text.

Use this structure:

{
  "questions": [
    {
      "difficulty": "{$difficulty}",
      "curriculum_content_id": 123,
      "question": "Question text",
      "options": [
        "Option one",
        "Option two",
        "Option three",
        "Option four"
      ],
      "correct_answer": "Option one",
      "explanation": "Short explanation",
      "topic": "Topic name",
      "button_sequence": []
    }
  ]
}

The questions array must contain exactly {$count} questions.

Every question must have the difficulty "{$difficulty}".
The correct_answer must exactly match one of the four options.
Each curriculum_content_id must match one of the supplied IDs.
PROMPT;

        /*
        |--------------------------------------------------------------------------
        | OPENAI REQUEST
        |--------------------------------------------------------------------------
        */

        $responseSchema = [
            'type' => 'object',
            'additionalProperties' => false,
            'properties' => [
                'questions' => [
                    'type' => 'array',
                    'minItems' => $count,
                    'maxItems' => $count,
                    'items' => [
                        'type' => 'object',
                        'additionalProperties' => false,
                        'properties' => [
                            'difficulty' => [
                                'type' => 'string',
                            ],
                            'curriculum_content_id' => [
                                'type' => 'integer',
                            ],
                            'question' => [
                                'type' => 'string',
                            ],
                            'options' => [
                                'type' => 'array',
                                'minItems' => 4,
                                'maxItems' => 4,
                                'items' => [
                                    'type' => 'string',
                                ],
                            ],
                            'correct_answer' => [
                                'type' => 'string',
                            ],
                            'explanation' => [
                                'type' => 'string',
                            ],
                            'topic' => [
                                'type' => 'string',
                            ],
                            'button_sequence' => [
                                'type' => 'array',
                                'items' => [
                                    'type' => 'string',
                                ],
                            ],
                        ],
                        'required' => [
                            'difficulty',
                            'curriculum_content_id',
                            'question',
                            'options',
                            'correct_answer',
                            'explanation',
                            'topic',
                            'button_sequence',
                        ],
                    ],
                ],
            ],
            'required' => [
                'questions',
            ],
        ];

        $anthropic = app(Anthropic::class);

        if (! $anthropic->isConfigured()) {
            throw new \Exception(
                'Games AI is not configured because services.anthropic.api_key is not set.'
            );
        }

        $response = $anthropic->messages(
            [
                'model' => config('services.anthropic.model'),

                'max_tokens' => (int) config('services.anthropic.generation_max_tokens', 8192),

                'system' => $prompt,

                'messages' => [
                    [
                        'role' => 'user',
                        'content' => "Generate exactly {$count} {$difficultyName} "
                            . "{$gameName} questions for {$className} "
                            . "{$subjectName}, using only the supplied curriculum.",
                    ],
                ],

                'tools' => [
                    [
                        'name' => 'game_questions',
                        'description' => 'Return the generated CalMathics game questions.',
                        'input_schema' => $responseSchema,
                    ],
                ],

                'tool_choice' => [
                    'type' => 'tool',
                    'name' => 'game_questions',
                ],
            ],
            120
        );

        /*
        |--------------------------------------------------------------------------
        | CHECK ANTHROPIC RESPONSE
        |--------------------------------------------------------------------------
        */

        if ($response->failed()) {
            throw new \Exception(
                'Games AI error: ' . $response->body()
            );
        }

        $data = $response->json() ?? [];

        /*
        |--------------------------------------------------------------------------
        | READ THE STRUCTURED TOOL RESULT
        |--------------------------------------------------------------------------
        |
        | A forced tool call returns the questions inside the tool_use block.
        | As a fallback, accept plain JSON text if the model ignored the tool.
        |
        */

        $result = $anthropic->toolInput($data, 'game_questions');

        if ($result === null) {
            $text = trim((string) $anthropic->text($data));

            if ($text === '') {
                throw new \Exception(
                    'Games AI returned no questions.'
                );
            }

            $result = json_decode($text, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception(
                    "Games AI returned invalid structured question data. "
                    . "JSON error: " . json_last_error_msg()
                    . "\nResponse excerpt: "
                    . mb_substr($text, 0, 1500)
                );
            }
        }

        if (
            !is_array($result) ||
            !isset($result['questions']) ||
            !is_array($result['questions'])
        ) {
            throw new \Exception(
                'Games AI returned an invalid question structure.'
            );
        }

        if (count($result['questions']) !== $count) {
            throw new \Exception(
                "Games AI returned "
                . count($result['questions'])
                . " questions instead of {$count}. Please try again."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDATE AND NORMALISE QUESTIONS
        |--------------------------------------------------------------------------
        */

        $allowedContentIds = $curriculumContents
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $normalisedQuestions = [];

        /*
        |--------------------------------------------------------------------------
        | CREATE RANDOM ANSWER POSITION POOL
        |--------------------------------------------------------------------------
        |
        | For games with at least four questions, A, B, C and D will each
        | appear as the correct answer at least once.
        |
        | Any remaining answer positions are chosen randomly.
        |
        | The complete pool is then shuffled so there is no fixed ABCD
        | sequence.
        |
        */

        $answerPositions = ['A', 'B', 'C', 'D'];
        $answerPositionPool = [];

        if ($count >= 4) {
            $answerPositionPool = $answerPositions;

            while (count($answerPositionPool) < $count) {
                $answerPositionPool[] = $answerPositions[
                    random_int(0, 3)
                ];
            }
        } else {
            while (count($answerPositionPool) < $count) {
                $answerPositionPool[] = $answerPositions[
                    random_int(0, 3)
                ];
            }
        }

        shuffle($answerPositionPool);

        /*
        |--------------------------------------------------------------------------
        | NORMALISE EACH QUESTION
        |--------------------------------------------------------------------------
        */

        foreach ($result['questions'] as $index => $question) {
            if (!is_array($question)) {
                throw new \Exception(
                    'Games AI returned an invalid question at position '
                    . ($index + 1) . '.'
                );
            }

            $contentId = filter_var(
                $question['curriculum_content_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $contentId === false ||
                !in_array((int) $contentId, $allowedContentIds, true)
            ) {
                throw new \Exception(
                    'Games AI returned an invalid curriculum_content_id '
                    . 'for question ' . ($index + 1) . '.'
                );
            }

            $questionText = trim(
                (string) ($question['question'] ?? '')
            );

            $correctAnswer = $this->normaliseOptionTokens(
                trim((string) ($question['correct_answer'] ?? ''))
            );

            $rawOptions = $question['options'] ?? null;

            if (!is_array($rawOptions)) {
                throw new \Exception(
                    'Question ' . ($index + 1)
                    . ' does not contain valid answer options.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | NORMALISE OPTIONS
            |--------------------------------------------------------------------------
            */

            $options = array_values(
                array_map(
                    fn ($option) => is_string($option)
                        ? $this->normaliseOptionTokens(trim($option))
                        : '',
                    $rawOptions
                )
            );

            if (
                count($options) !== 4 ||
                in_array('', $options, true) ||
                count(array_unique($options)) !== 4
            ) {
                throw new \Exception(
                    'Question ' . ($index + 1)
                    . ' must contain exactly four distinct, non-empty options.'
                );
            }

            if (!in_array($correctAnswer, $options, true)) {
                throw new \Exception(
                    'The correct answer does not exactly match an option '
                    . 'in question ' . ($index + 1) . '.'
                );
            }

            if ($questionText === '') {
                throw new \Exception(
                    'Question ' . ($index + 1) . ' has no question text.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | GET RANDOM CORRECT ANSWER POSITION
            |--------------------------------------------------------------------------
            */

            $targetPosition = $answerPositionPool[$index];

            $targetIndex = array_search(
                $targetPosition,
                $answerPositions,
                true
            );

            /*
            |--------------------------------------------------------------------------
            | REMOVE CORRECT ANSWER FROM ORIGINAL OPTIONS
            |--------------------------------------------------------------------------
            */

            $correctIndex = array_search(
                $correctAnswer,
                $options,
                true
            );

            if ($correctIndex === false) {
                throw new \Exception(
                    'Unable to locate the correct answer in question '
                    . ($index + 1) . '.'
                );
            }

            $correctOption = $options[$correctIndex];

            unset($options[$correctIndex]);

            $options = array_values($options);

            /*
            |--------------------------------------------------------------------------
            | SHUFFLE INCORRECT ANSWERS
            |--------------------------------------------------------------------------
            */

            shuffle($options);

            /*
            |--------------------------------------------------------------------------
            | INSERT CORRECT ANSWER AT RANDOM POSITION
            |--------------------------------------------------------------------------
            */

            array_splice(
                $options,
                $targetIndex,
                0,
                [$correctOption]
            );

            /*
            |--------------------------------------------------------------------------
            | CONVERT OPTIONS TO A/B/C/D
            |--------------------------------------------------------------------------
            */

            $letterOptions = [
                'A' => $options[0],
                'B' => $options[1],
                'C' => $options[2],
                'D' => $options[3],
            ];

            /*
            |--------------------------------------------------------------------------
            | FORMAT EXPLANATION MATHEMATICS
            |--------------------------------------------------------------------------
            */

            $explanation = $this->formatExplanationMath(
                trim(
                    (string) ($question['explanation'] ?? '')
                )
            );

            /*
            |--------------------------------------------------------------------------
            | STORE NORMALISED QUESTION
            |--------------------------------------------------------------------------
            */

            $normalisedQuestions[] = [
                'difficulty' => $difficulty,

                'curriculum_content_id' => (int) $contentId,

                'question' => $questionText,

                'options' => $letterOptions,

                'correct_answer' => $correctAnswer,

                'explanation' => $explanation,

                'topic' => trim(
                    (string) ($question['topic'] ?? '')
                ),

                'button_sequence' => $this->normaliseButtonSequence(
                    $question['button_sequence'] ?? []
                ),
            ];
        }

        return $normalisedQuestions;
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT EXPLANATION MATHEMATICS
    |--------------------------------------------------------------------------
    |
    | Converts important inline mathematical expressions such as fractions,
    | roots and equations into display mathematics in the explanation.
    |
    */

    private function formatExplanationMath(string $text): string
    {
        if ($text === '') {
            return '';
        }

        return preg_replace_callback(
            '/\\\\\((.*?)\\\\\)/s',
            function ($matches) {
                $math = trim($matches[1]);

                $shouldDisplay =
                    str_contains($math, '\\frac') ||
                    str_contains($math, '\\dfrac') ||
                    str_contains($math, '\\tfrac') ||
                    str_contains($math, '\\sqrt') ||
                    str_contains($math, '\\sum') ||
                    str_contains($math, '\\int') ||
                    str_contains($math, '=');

                if (!$shouldDisplay) {
                    return $matches[0];
                }

                return "\n\\[\n"
                    . $math
                    . "\n\\]\n";
            },
            $text
        ) ?? $text;
    }

    /*
    |--------------------------------------------------------------------------
    | CALCULATOR KNOWLEDGE
    |--------------------------------------------------------------------------
    */

    private function calculatorKnowledge(): string
    {
        return CalculatorButtons::promptSummary();
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISE BUTTON SEQUENCE
    |--------------------------------------------------------------------------
    |
    | Incorrect button labels must not cause a whole batch to fail.
    | Convert common aliases to canonical names and discard unknown entries.
    |
    */

    private function normaliseButtonSequence(mixed $sequence): array
    {
        if (!is_array($sequence)) {
            return [];
        }

        $aliases = $this->buttonAliases();
        $allowedButtons = array_map(
            'strval',
            array_keys(CalculatorButtons::knowledge())
        );

        $cleanSequence = [];

        foreach ($sequence as $button) {
            if (!is_string($button)) {
                continue;
            }

            $button = trim($button);
            $button = $aliases[$button] ?? $button;

            if (in_array($button, $allowedButtons, true)) {
                $cleanSequence[] = $button;
            }
        }

        return $cleanSequence;
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISE KEY TOKENS INSIDE ANSWER OPTIONS
    |--------------------------------------------------------------------------
    |
    | Options may contain sequences such as "[[shift]] [[opened_brackets]]".
    | Convert any common alias to the canonical key name so the image
    | renderer always finds the right key.
    |
    */

    private function normaliseOptionTokens(string $text): string
    {
        $aliases = $this->buttonAliases();
        $allowedButtons = array_map(
            'strval',
            array_keys(CalculatorButtons::knowledge())
        );

        return preg_replace_callback(
            '/\[\[([a-zA-Z0-9_+\-]+)\]\]/',
            function ($matches) use ($aliases, $allowedButtons) {
                $name = strtolower(trim($matches[1]));
                $name = $aliases[$name] ?? $name;

                if (!in_array($name, $allowedButtons, true)) {
                    return $matches[0];
                }

                return '[['
                    . $name
                    . ']]';
            },
            $text
        ) ?? $text;
    }

    /*
    |--------------------------------------------------------------------------
    | BUTTON ALIASES
    |--------------------------------------------------------------------------
    */

    private function buttonAliases(): array
    {
        return [
            'brackets' => 'opened_brackets',
            'open_bracket' => 'opened_brackets',
            'opening_bracket' => 'opened_brackets',
            'opened_bracket' => 'opened_brackets',
            'close_bracket' => 'closed_bracket',
            'closing_bracket' => 'closed_bracket',
            'closed_brackets' => 'closed_bracket',
            'decimal' => 'decimal_point',
            'powers' => 'general_power',
            'power' => 'general_power',
            'dms' => 'degree_minute_second',
            'degree' => 'degree_minute_second',
            'squareroot' => 'square_root',
            'sqrt' => 'square_root',
            'sd' => 'standard_to_decimal',
            'mplus' => 'm_plus',
            'memory' => 'recall',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | MISSING CURRICULUM MESSAGE
    |--------------------------------------------------------------------------
    |
    | Explains which subject and class level combinations the curriculum
    | actually covers, so the student can pick a valid combination.
    |
    */

    private function missingCurriculumMessage(
        string $subject,
        string $classLevel,
        string $subjectName,
        string $className
    ): string {
        $message = "No curriculum content found for {$subjectName} - {$className}.";

        $requestedLevels = $this->levelSlugs($classLevel);
        $subjectLevels = $this->availableLevels($subject);
        $subjectsAtLevel = $this->availableSubjects($classLevel);

        $subjectHasLevel = array_intersect($requestedLevels, $subjectLevels) !== [];

        if (! $subjectHasLevel) {
            if ($subject !== 'core_mathematics'
                && in_array('core_mathematics', $subjectsAtLevel, true)
            ) {
                return $message
                    . " {$className} is only available for Core Mathematics. "
                    . "Please select Core Mathematics for {$className}, then try again.";
            }

            $otherLevels = array_diff($subjectLevels, $requestedLevels);

            if ($otherLevels !== []) {
                return $message
                    . " {$subjectName} is available for "
                    . $this->readableList(
                        array_map(
                            fn ($level) => $this->className($level),
                            array_values($otherLevels)
                        )
                    )
                    . '. Please choose one of those class levels and try again.';
            }
        }

        return $message
            . ' Please choose a different subject or class level and try again.';
    }

    /*
    |--------------------------------------------------------------------------
    | LEVEL SLUGS
    |--------------------------------------------------------------------------
    */

    private function levelSlugs(string $classLevel): array
    {
        if (in_array($classLevel, ['wassce_mode', 'wassce'], true)) {
            return ['basic_10', 'basic_11', 'basic_12'];
        }

        return [$classLevel];
    }

    /*
    |--------------------------------------------------------------------------
    | AVAILABLE LEVELS FOR A SUBJECT
    |--------------------------------------------------------------------------
    */

    private function availableLevels(string $subject): array
    {
        return DB::table('curriculum_levels')
            ->join(
                'curriculum_subjects',
                'curriculum_levels.curriculum_subject_id',
                '=',
                'curriculum_subjects.id'
            )
            ->where('curriculum_subjects.slug', $subject)
            ->pluck('curriculum_levels.slug')
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | AVAILABLE SUBJECTS FOR A CLASS LEVEL
    |--------------------------------------------------------------------------
    */

    private function availableSubjects(string $classLevel): array
    {
        return DB::table('curriculum_subjects')
            ->join(
                'curriculum_levels',
                'curriculum_levels.curriculum_subject_id',
                '=',
                'curriculum_subjects.id'
            )
            ->whereIn('curriculum_levels.slug', $this->levelSlugs($classLevel))
            ->distinct()
            ->pluck('curriculum_subjects.slug')
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | READABLE LIST
    |--------------------------------------------------------------------------
    */

    private function readableList(array $items): string
    {
        if (count($items) <= 1) {
            return implode('', $items);
        }

        $last = array_pop($items);

        return implode(', ', $items) . ' and ' . $last;
    }

    /*
    |--------------------------------------------------------------------------
    | GET CURRICULUM CONTENT
    |--------------------------------------------------------------------------
    */

    private function getCurriculumContents(
        string $subject,
        string $classLevel
    ) {
        $query = DB::table('curriculum_contents')
            ->join(
                'curriculum_strands',
                'curriculum_contents.curriculum_strand_id',
                '=',
                'curriculum_strands.id'
            )
            ->join(
                'curriculum_levels',
                'curriculum_strands.curriculum_level_id',
                '=',
                'curriculum_levels.id'
            )
            ->join(
                'curriculum_subjects',
                'curriculum_levels.curriculum_subject_id',
                '=',
                'curriculum_subjects.id'
            )
            ->select(
                'curriculum_contents.id',
                'curriculum_contents.content',
                'curriculum_strands.name as strand_name'
            )
            ->where(
                'curriculum_subjects.slug',
                $subject
            );

        /*
        |--------------------------------------------------------------------------
        | WASSCE MODE
        |--------------------------------------------------------------------------
        |
        | WASSCE Mode uses Basic 10, Basic 11 and Basic 12 content
        | for the selected subject only.
        |
        */

        if (in_array($classLevel, ['wassce_mode', 'wassce'], true)) {
            $query->whereIn(
                'curriculum_levels.slug',
                [
                    'basic_10',
                    'basic_11',
                    'basic_12',
                ]
            );
        } else {
            $query->where(
                'curriculum_levels.slug',
                $classLevel
            );
        }

        return $query
            ->orderBy('curriculum_levels.id')
            ->orderBy('curriculum_strands.sort_order')
            ->orderBy('curriculum_contents.sort_order')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | GAME NAME
    |--------------------------------------------------------------------------
    */

    private function gameName(string $game): string
    {
        return match ($game) {
            'calculator_detective' => 'Calculator Detective',
            'chief_examiner' => 'Chief Examiner',
            'find_the_key' => 'Find the Key',
            'calculator_race' => 'Calculator Race',
            'calculator_keyboard' => 'The Calculator Keyboard',
            default => 'CalMathics Mathematics Game',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | SUBJECT NAME
    |--------------------------------------------------------------------------
    */

    private function subjectName(string $subject): string
    {
        return match ($subject) {
            'core_mathematics' => 'Core Mathematics',
            'further_mathematics' => 'Further Mathematics',
            default => 'Core Mathematics',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | CLASS LEVEL NAME
    |--------------------------------------------------------------------------
    */

    private function className(string $classLevel): string
    {
        return match ($classLevel) {
            'pre_shs' => 'Pre-SHS',
            'basic_10' => 'Basic 10',
            'basic_11' => 'Basic 11',
            'basic_12' => 'Basic 12',
            'wassce_mode', 'wassce' => 'WASSCE Mode',
            default => 'Basic 12',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | DIFFICULTY NAME
    |--------------------------------------------------------------------------
    */

    private function difficultyName(string $difficulty): string
    {
        return match ($difficulty) {
            'easy' => 'Beginner',
            'medium' => 'Master',
            'hard' => 'Grandmaster',
            default => 'Beginner',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | GAME PURPOSE
    |--------------------------------------------------------------------------
    */

    private function gamePurpose(string $game): string
    {
        return match ($game) {
            'calculator_detective' =>
                'Calculator Detective teaches students to identify mistakes '
                . 'in scientific calculator use, mathematical expression entry, '
                . 'calculator procedures, and mathematical problem solving.',

            'chief_examiner' =>
                'Chief Examiner trains students to think like a WASSCE examiner. '
                . 'Focus on examiner judgment: awarding marks, working and presentation, '
                . 'calculator use, examination instructions and rules, and identifying errors in solutions. '
                . 'Distribute questions as evenly as possible across these five areas (aim for 2 per area for a 10-question set). '
                . 'Keep scenarios short, realistic for Ghanaian SHS/WASSCE, and test judgment not rote recall.',

            'find_the_key' =>
                'Find the Key teaches students to identify the correct '
                . 'calculator key, function, or sequence needed for a task.',

            'calculator_race' =>
                'Calculator Race develops speed, accuracy, and confidence '
                . 'in mathematical and calculator-based challenges.',

            'calculator_keyboard' =>
                'The Calculator Keyboard teaches students what each key on the '
                . '991ES Plus does, how primary and SHIFT functions differ, '
                . 'which key combinations produce short functions, and what the '
                . 'keyboard colour markings mean.',

            default =>
                'Teach students mathematics and appropriate scientific '
                . 'calculator use.',
        };
    }
}