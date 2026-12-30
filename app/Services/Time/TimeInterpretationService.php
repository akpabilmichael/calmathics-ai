<?php

namespace App\Services\Time;

use App\Models\Time\TimeReport;
use App\Services\Anthropic;
use Illuminate\Support\Arr;
use RuntimeException;

class TimeInterpretationService
{
    public function __construct(private readonly Anthropic $anthropic) {}

    /**
     * Ask the model to explain the verified statistics. The model receives
     * aggregates only; it never receives participant codes or individual
     * responses.
     *
     * @return array<string, array<string, mixed>>
     */
    public function generate(TimeReport $report): array
    {
        if (! $this->anthropic->isConfigured()) {
            throw new RuntimeException('The CalMathics AI service is not configured.');
        }

        $snapshot = $report->data_snapshot;

        if (! is_array($snapshot) || $snapshot === []) {
            throw new RuntimeException('Generate the report data before asking for an AI interpretation.');
        }

        $promptSnapshot = $snapshot;

        if (! $report->include_teachers) {
            unset($promptSnapshot['teacher']);
        }

        if (! $report->include_students) {
            unset($promptSnapshot['student']);
        }

        $response = $this->anthropic->messages([
            'model' => config('services.anthropic.model'),
            'max_tokens' => 4096,
            'system' => $this->systemPrompt($report),
            'tools' => [[
                'name' => 'submit_time_interpretation',
                'description' => 'Submit the required TiME report interpretation sections.',
                'input_schema' => $this->schema(),
            ]],
            'tool_choice' => [
                'type' => 'tool',
                'name' => 'submit_time_interpretation',
            ],
            'messages' => [[
                'role' => 'user',
                'content' => 'REPORT STYLE: '.$report->styleLabel()."\n"
                    .'REPORT BASIS: '.$report->basisLabel()."\n"
                    ."PROJECT RATIONALE:\n".json_encode(config('time.rationale'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n\n"
                    ."PROGRAMME OBJECTIVES:\n".json_encode(config('time.objectives'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)."\n\n"
                    ."VERIFIED DATA:\n".json_encode($promptSnapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            ]],
        ], 120, true);

        if ($response->failed()) {
            throw new RuntimeException('The AI interpretation service returned an error.');
        }

        $input = $this->anthropic->toolInput($response->json() ?? [], 'submit_time_interpretation');

        if (! is_array($input)) {
            throw new RuntimeException('The AI interpretation did not return the expected structured response.');
        }

        return $this->normaliseSections($input);
    }

    /**
     * Deterministic wording used when the AI service is unavailable. It only
     * restates figures already calculated by Laravel.
     *
     * @param  array<string, mixed>  $snapshot
     * @return array<string, array<string, mixed>>
     */
    public function fallback(array $snapshot): array
    {
        $overview = $snapshot['overview'] ?? [];
        $teacher = $snapshot['teacher'] ?? [];
        $student = $snapshot['student'] ?? [];
        $comparison = $teacher['comparison'] ?? [];
        $pre = $teacher['pre'] ?? [];
        $post = $teacher['post'] ?? [];
        $isTechnical = ($snapshot['meta']['report_style'] ?? 'technical') === 'technical';
        $toolkit = (string) config('time.toolkit.recommendation');

        $findings = [
            'Schools reached: '.($overview['schools'] ?? 0).'.',
            'Teachers reached: '.($overview['teachers'] ?? 0).'; '.($overview['pre'] ?? 0).' pre-training and '.($overview['post'] ?? 0).' post-training questionnaires recorded.',
            'Matched pre/post pairs: '.($overview['matched'] ?? 0).'; pre-only: '.($overview['pre_only'] ?? 0).'; post-only: '.($overview['post_only'] ?? 0).'.',
            'Students assessed on paper: '.($overview['students'] ?? 0).'.',
        ];

        $teacherInterpretation = $isTechnical
            ? 'The teacher data describe self-reported familiarity before and after training. Matched comparisons are limited to teachers who submitted both questionnaires.'
            : 'The teacher data show how confident teachers felt about using the scientific calculator before and after the TiME training. The comparison only includes teachers who completed both questionnaires, so it gives the clearest picture of change.';

        if (($comparison['overall_pre_mean'] ?? null) !== null && ($comparison['overall_post_mean'] ?? null) !== null) {
            $teacherInterpretation .= $isTechnical
                ? ' Across the eleven competency areas, the mean familiarity rating moved from '
                    .number_format((float) $comparison['overall_pre_mean'], 2)
                    .' to '.number_format((float) $comparison['overall_post_mean'], 2)
                    .' (change '.number_format((float) $comparison['overall_delta'], 2).' points).'
                : ' On a five-point confidence scale, the average across the eleven areas moved from '
                    .number_format((float) $comparison['overall_pre_mean'], 2)
                    .' before training to '.number_format((float) $comparison['overall_post_mean'], 2)
                    .' after training. This shows whether teachers felt more prepared to use the calculator in class. Teachers who are more confident with the calculator are better able to demonstrate techniques clearly, supporting students\' WASSCE preparation.';
        }

        $teacherRecommendations = [
            'Continue practical demonstrations for the competency areas with the lowest post-training familiarity.',
            'Follow up with teachers who completed the pre-training questionnaire but have not yet completed the post-training questionnaire.',
            'Use the findings in a department Professional Learning Community (PLC) session to practise the lowest-confidence calculator areas.',
            $toolkit,
        ];

        $studentInterpretation = $isTechnical
            ? 'Student results describe reported confidence and calculator experience. They are not a demonstration of practical calculator competence.'
            : 'Student responses describe how confident students feel about calculator use and what access they have at school and at home. These are self-reports, not a practical test. Students who report low confidence in specific areas need more classroom practice, which affects how well they handle calculator-assisted questions in WASSCE.';
        $studentRecommendations = [
            'Use the lowest-confidence competency areas to guide classroom demonstrations.',
            'Keep self-reported confidence separate from any future practical assessment.',
            'Increase the student sample in schools with few completed paper forms before drawing school-level conclusions.',
            'Use the student findings in a PLC session to plan calculator practice for the weakest areas.',
            $toolkit,
        ];

        if (($student['n'] ?? 0) === 0) {
            $studentInterpretation = 'No student paper responses were recorded for this period.';
        }

        $studentFindings = ($student['n'] ?? 0) > 0
            ? ['Student responses recorded: '.($student['n'] ?? 0).'.']
            : ['No student responses were recorded for this period.'];

        $lowestStudent = $this->lowestCompetency($student['competencies'] ?? []);

        if ($lowestStudent !== null) {
            $studentFindings[] = 'Lowest student confidence area: '.$lowestStudent['label'].' (only '.number_format($lowestStudent['familiar_pct'], 1).'% report being confident or very confident).';
        }

        $lowest = $this->lowestCompetency($pre['competencies'] ?? []);

        if ($lowest !== null) {
            $findings[] = 'Lowest pre-training familiarity area: '.$lowest['label'].' (only '.number_format($lowest['familiar_pct'], 1).'% rate themselves familiar or very familiar).';
        }

        $lowestPost = $this->lowestCompetency($post['competencies'] ?? []);

        if ($lowestPost !== null) {
            $findings[] = 'Lowest post-training familiarity area: '.$lowestPost['label'].' (only '.number_format($lowestPost['familiar_pct'], 1).'% rate themselves familiar or very familiar).';
        }

        $dependence = $this->combinedPercentage($pre['dependence_attitude'] ?? [], [1, 2]);

        if ($dependence !== null) {
            $findings[] = $dependence['percentage'].'% of teachers agree that calculator use makes students overly dependent and weakens manual calculation skills. That means about '.round($dependence['percentage'] / 10).' out of every 10 teachers.';
        }

        $cheating = $this->combinedPercentage($pre['cheating_attitude'] ?? [], [1, 2]);

        if ($cheating !== null) {
            $findings[] = $cheating['percentage'].'% of teachers agree that calculator use encourages cheating in Mathematics examinations.';
        }

        $relevance = $this->combinedPercentage($post['training_relevance'] ?? [], [4, 5]);

        if ($relevance !== null) {
            $findings[] = $relevance['percentage'].'% of teachers rate the training as relevant or highly relevant. That means about '.round($relevance['percentage'] / 10).' out of every 10 teachers.';
        }

        $practical = $this->combinedPercentage($post['training_practical'] ?? [], [4, 5]);

        if ($practical !== null) {
            $findings[] = $practical['percentage'].'% of teachers rate the practical demonstrations as useful or very useful.';
        }

        return [
            'executive_summary' => $this->section(
                $findings,
                $isTechnical
                    ? 'This report summarises the verified TiME assessment data for the selected period. The figures are descriptive; they do not establish causation.'
                    : 'In plain terms, this report shows how teachers and students currently use scientific calculators, what changed after the TiME training, and where more support is needed to improve students\' Mathematics learning and WASSCE preparation.',
                ['The programme has a measurable assessment base that can be used for follow-up and school-level support.'],
                ['Review the findings with the programme team before finalising external communication.', $toolkit]
            ),
            'teacher_findings' => $this->section(
                $findings,
                $teacherInterpretation,
                ['Teacher familiarity is self-reported.'],
                $teacherRecommendations
            ),
            'student_findings' => $this->section(
                $studentFindings,
                $studentInterpretation,
                ['Reported confidence is self-reported.'],
                $studentRecommendations
            ),
            'comparison' => $this->section(
                [
                    'Matched pairs: '.($comparison['pairs'] ?? 0).'.',
                    ($comparison['pairs'] ?? 0) > 0
                        ? round((($comparison['participants_improved'] ?? 0) / $comparison['pairs']) * 100, 1).'% of matched teachers improved their overall familiarity score.'
                        : 'No matched teachers were available for comparison.',
                    ($comparison['pairs'] ?? 0) > 0
                        ? round((($comparison['participants_declined'] ?? 0) / $comparison['pairs']) * 100, 1).'% of matched teachers recorded a lower overall familiarity score.'
                        : '',
                ],
                'Only teachers with both questionnaires contribute to the matched comparison. Unmatched responses are reported separately.',
                ['Matched results are more robust than comparing unrelated pre and post groups.'],
                ['Use the matched results in programme reporting and note the unmatched counts transparently.', 'Use the matched findings in a PLC session to agree on follow-up practice for the lowest-scoring areas.']
            ),
            'implementation' => $this->section(
                [
                    'Training sessions recorded: '.($snapshot['monitoring']['trainings_total'] ?? 0).'.',
                    'Sessions completed: '.($snapshot['monitoring']['trainings_completed'] ?? 0).'.',
                    'Teachers expected: '.($snapshot['monitoring']['teachers_expected'] ?? 0).'; fully participated: '.($snapshot['monitoring']['teachers_attended'] ?? 0).'.',
                    'Students assessed: '.($snapshot['monitoring']['students_assessed'] ?? 0).' against a target of '.($snapshot['monitoring']['students_target'] ?? 0).'.',
                ],
                'Implementation monitoring shows whether the planned sessions and paper sample were completed.',
                ['Gaps between expected and actual participation limit the strength of the findings.'],
                ['Follow up on incomplete sessions and low-response schools before finalising the report.']
            ),
            'conclusion' => $this->section(
                ['The report presents descriptive findings from the TiME assessment instruments.'],
                'The evidence base should be strengthened through consistent post-training completion and a representative student sample.',
                ['The programme can use these results for internal improvement and partner reporting.'],
                ['Finalise the report only after a coordinator has reviewed the wording and checked the response counts.']
            ),
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, array<string, mixed>>
     */
    private function normaliseSections(array $input): array
    {
        $sections = [];
        $names = ['executive_summary', 'teacher_findings', 'student_findings', 'comparison', 'implementation', 'conclusion'];

        foreach ($names as $name) {
            $section = Arr::get($input, $name);

            if (! is_array($section)) {
                $section = [];
            }

            $sections[$name] = $this->section(
                $this->stringList($section['key_findings'] ?? []),
                trim((string) ($section['interpretation'] ?? '')),
                $this->stringList($section['implications'] ?? []),
                $this->stringList($section['recommendations'] ?? [])
            );
        }

        return $sections;
    }

    /**
     * @param  array<int, string>  $keyFindings
     * @param  array<int, string>  $implications
     * @param  array<int, string>  $recommendations
     * @return array<string, mixed>
     */
    private function section(
        array $keyFindings,
        string $interpretation,
        array $implications,
        array $recommendations
    ): array {
        return [
            'key_findings' => array_values(array_filter($keyFindings)),
            'interpretation' => $interpretation,
            'implications' => array_values(array_filter($implications)),
            'recommendations' => array_values(array_filter($recommendations)),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function stringList(mixed $value): array
    {
        if (is_string($value)) {
            return [trim($value)];
        }

        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter(array_map(
            fn ($item) => is_scalar($item) ? trim((string) $item) : '',
            $value
        )));
    }

    /**
     * Combine selected response keys into one percentage, e.g. Agree and
     * Strongly Agree.
     *
     * @return array{count: int, n: int, percentage: float}|null
     */
    private function combinedPercentage(array $distribution, array $keys): ?array
    {
        $n = (int) ($distribution['n'] ?? 0);

        if ($n === 0) {
            return null;
        }

        $count = 0;

        foreach ($keys as $key) {
            $count += (int) ($distribution['rows'][(string) $key]['count'] ?? 0);
        }

        return [
            'count' => $count,
            'n' => $n,
            'percentage' => round(($count / $n) * 100, 1),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $competencies
     * @return array{label: string, mean: float, familiar_pct: float}|null
     */
    private function lowestCompetency(array $competencies): ?array
    {
        $valid = collect($competencies)
            ->filter(fn ($competency) => isset($competency['mean']) && $competency['mean'] !== null);

        if ($valid->isEmpty()) {
            return null;
        }

        $lowest = $valid->sortBy('mean')->first();

        return [
            'label' => (string) ($lowest['label'] ?? ''),
            'mean' => (float) $lowest['mean'],
            'familiar_pct' => (float) ($lowest['familiar_pct'] ?? 0),
        ];
    }

    private function systemPrompt(TimeReport $report): string
    {
        $styleInstruction = $report->isTechnical()
            ? 'This is a technical report. Use precise assessment language. Refer to means, distributions, matched pairs, missing responses and response counts. Each interpretation should explain what the statistical pattern shows without overstating it.'
            : 'This is a non-technical report for teachers, school leaders, parents and partner organisations. Avoid statistical jargon. Explain in plain language what the findings mean for teachers, students\' learning and WASSCE preparation. Explicitly explain how the findings affect students\' Mathematics learning, confidence and examination preparation. Translate numbers into practical meaning. Do not present tables of statistics or use terms such as mean, median, standard deviation or baseline unless you explain them in everyday words.';

        return <<<PROMPT
You are a senior assessment and programme evaluation specialist writing for CalMathics TiME (Technology-Integrated Mathematics Education) in Ghana.

Your task is to explain VERIFIED statistics that have already been calculated by the Laravel application. The report style is: {$report->styleLabel()}.

STYLE INSTRUCTION
{$styleInstruction}

PROJECT RATIONALE
The project rationale is supplied in the user message. Use it to frame the report and its recommendations. Do not reproduce the rationale as a separate report section.

PROGRAMME OBJECTIVES
The report must address the teacher and student objectives supplied by the application. Keep the findings and recommendations focused on access, use, experience, perceptions, attitudes, familiarity, confidence, training relevance, further support and implications for students' Mathematics learning and WASSCE preparation.

TOOLKIT RECOMMENDATION
Subtly introduce the CalMathics Toolkit where relevant as a practical resource for addressing identified challenges. Do not claim that the Toolkit was evaluated by this study, and do not present it as a substitute for teacher training.

WRITING STYLE
1. Write direct, factual statements. Do not use hedging or probability language. Avoid words such as appears, seems, likely, probably, possibly, may suggest and suggests. State what the data show.
2. Do not include a statement about the absence of classroom observation or independent verification. Do not add disclaimer paragraphs about observed competency.
3. In interpretations and recommendations, express results as percentages and, where helpful, as simple proportions such as "4 out of every 10 teachers".
4. Combine positive agreement categories into one direct statement. For example, add Agree and Strongly Agree and say "86% of teachers agree that the training was relevant" rather than listing "16% agree and 70% strongly agree".
5. Write key findings as short, direct statements. Write implications as concise meanings. Follow this style:
   Key finding: Over 85% believe scientific calculator mastery is important for grades A1–C6 in WASSCE Mathematics.
   Implication: Teachers recognise the importance of calculator proficiency to examination success.
   Key finding: About 60% demonstrated average proficiency.
   Implication: Many students are not adequately prepared to maximise the calculator's benefits during examinations.
6. Include practical follow-up actions for the school. Select some recommendations that are suitable for integration into Professional Learning Community (PLC) sessions and say so explicitly.
7. Recommendations must be practical, specific and linked to the findings. Where relevant, identify the CalMathics Toolkit as a support.

STRICT RULES
1. Use only the figures and labels present in the VERIFIED DATA. Never invent, estimate or extrapolate a number.
2. Do not claim causation. Use descriptive language.
3. Keep self-reported familiarity/confidence separate from demonstrated or observed competency.
4. Clearly acknowledge missing responses, unmatched pre/post responses and small samples where relevant.
5. Write in clear, professional English suitable for schools and partner organisations.
6. Do not mention participant codes or individual respondents.
7. If a section has no data, say so plainly rather than filling it with invented findings.
8. Every section must contain key_findings, interpretation, implications and recommendations.
9. Keep each section concise: 2-5 key findings, 1 short interpretation paragraph, 2-4 implications and 2-4 recommendations.
10. Do not use markdown in the JSON fields.

The output must be submitted through the submit_time_interpretation tool.
PROMPT;
    }

    /**
     * @return array<string, mixed>
     */
    private function schema(): array
    {
        $section = [
            'type' => 'object',
            'properties' => [
                'key_findings' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                    'description' => 'Short factual findings drawn only from the verified data.',
                ],
                'interpretation' => [
                    'type' => 'string',
                    'description' => 'A short professional interpretation of those findings.',
                ],
                'implications' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                ],
                'recommendations' => [
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                ],
            ],
            'required' => ['key_findings', 'interpretation', 'implications', 'recommendations'],
        ];

        return [
            'type' => 'object',
            'properties' => [
                'executive_summary' => $section,
                'teacher_findings' => $section,
                'student_findings' => $section,
                'comparison' => $section,
                'implementation' => $section,
                'conclusion' => $section,
            ],
            'required' => [
                'executive_summary',
                'teacher_findings',
                'student_findings',
                'comparison',
                'implementation',
                'conclusion',
            ],
        ];
    }
}
