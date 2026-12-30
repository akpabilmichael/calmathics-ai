<?php

namespace App\Services\Time;

use App\Models\Time\TimeStudentAssessment;
use App\Models\Time\TimeTeacherAssessment;
use Illuminate\Support\Collection;

class TimeStatisticsService
{
    /**
     * Distribution for a single categorical or Likert question.
     *
     * Percentages always use the number of valid responses for that question
     * as the denominator. Missing responses are reported separately and are
     * never imputed.
     *
     * @return array<string, mixed>
     */
    public function distribution(iterable $values, array $scale = []): array
    {
        $collection = collect($values);
        $valid = $collection->filter(fn ($value) => $value !== null && $value !== '');
        $missing = $collection->count() - $valid->count();

        $counts = [];

        foreach (array_keys($scale) as $key) {
            $counts[(string) $key] = 0;
        }

        foreach ($valid as $value) {
            $key = is_bool($value) ? ($value ? '1' : '0') : (string) $value;
            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }

        $rows = [];

        foreach ($scale as $key => $label) {
            $key = (string) $key;
            $rows[$key] = [
                'label' => $label,
                'count' => $counts[$key] ?? 0,
            ];
        }

        foreach ($counts as $key => $count) {
            if (isset($rows[$key])) {
                continue;
            }

            $rows[$key] = [
                'label' => ucfirst(str_replace('_', ' ', $key)),
                'count' => $count,
            ];
        }

        $n = $valid->count();

        foreach ($rows as $key => $row) {
            $rows[$key]['percentage'] = $n > 0
                ? round(($row['count'] / $n) * 100, 1)
                : 0.0;
        }

        $numeric = $valid
            ->filter(fn ($value) => is_numeric($value))
            ->map(fn ($value) => (float) $value)
            ->values();

        return [
            'n' => $n,
            'missing' => $missing,
            'rows' => $rows,
            'mean' => $this->mean($numeric),
            'median' => $this->median($numeric),
            'sd' => $this->standardDeviation($numeric),
        ];
    }

    /**
     * Distribution for a multi-select question. Percentages refer to the
     * proportion of respondents who selected each option, so they can total
     * more than 100%.
     *
     * @param  iterable<int, array<int, string>|null>  $selections
     * @return array<string, mixed>
     */
    public function multiDistribution(iterable $selections, array $scale = []): array
    {
        $collection = collect($selections);
        $respondents = $collection->filter(fn ($value) => is_array($value) && $value !== []);
        $counts = [];

        foreach (array_keys($scale) as $key) {
            $counts[(string) $key] = 0;
        }

        foreach ($respondents as $values) {
            foreach (array_unique($values) as $value) {
                $key = (string) $value;
                $counts[$key] = ($counts[$key] ?? 0) + 1;
            }
        }

        $rows = [];
        $n = $respondents->count();

        foreach ($scale as $key => $label) {
            $key = (string) $key;
            $rows[$key] = [
                'label' => $label,
                'count' => $counts[$key] ?? 0,
                'percentage' => $n > 0 ? round((($counts[$key] ?? 0) / $n) * 100, 1) : 0.0,
            ];
        }

        foreach ($counts as $key => $count) {
            if (isset($rows[$key])) {
                continue;
            }

            $rows[$key] = [
                'label' => ucfirst(str_replace('_', ' ', $key)),
                'count' => $count,
                'percentage' => $n > 0 ? round(($count / $n) * 100, 1) : 0.0,
            ];
        }

        return [
            'n' => $n,
            'missing' => $collection->count() - $n,
            'rows' => $rows,
        ];
    }

    /**
     * Likert block for the teacher familiarity scale or the student
     * confidence scale.
     *
     * @param  Collection<int, TimeTeacherAssessment|TimeStudentAssessment>  $records
     * @return array<int, array<string, mixed>>
     */
    public function competencyBlock(Collection $records, array $competencies, array $scale): array
    {
        $block = [];

        foreach ($competencies as $number => $competency) {
            $distribution = $this->distribution(
                $records->pluck($competency['key']),
                $scale
            );

            $familiar = 0;

            foreach ($distribution['rows'] as $key => $row) {
                if ((int) $key >= 4) {
                    $familiar += $row['count'];
                }
            }

            $distribution['familiar_pct'] = $distribution['n'] > 0
                ? round(($familiar / $distribution['n']) * 100, 1)
                : 0.0;
            $distribution['label'] = $competency['label'];
            $distribution['number'] = $number;

            $block[$number] = $distribution;
        }

        return $block;
    }

    /**
     * Teacher pre- or post-training profile.
     *
     * @param  Collection<int, TimeTeacherAssessment>  $assessments
     * @return array<string, mixed>
     */
    public function teacherProfile(Collection $assessments, string $phase): array
    {
        $teacher = config('time.teacher');
        $calculatorModels = config('time.calculator_models');

        return [
            'phase' => $phase,
            'n' => $assessments->count(),
            'calculator_models' => $this->multiDistribution(
                $assessments->pluck('calculator_models'),
                $calculatorModels
            ),
            'student_access_band' => $this->distribution(
                $assessments->pluck('student_access_band'),
                $teacher['access_bands']
            ),
            'wassce_contribution_band' => $this->distribution(
                $assessments->pluck('wassce_contribution_band'),
                $teacher['access_bands']
            ),
            'wassce_section' => $this->distribution(
                $assessments->pluck('wassce_section'),
                $teacher['wassce_sections']
            ),
            'dependence_attitude' => $this->distribution(
                $assessments->pluck('dependence_attitude'),
                $teacher['agreement_scale']
            ),
            'cheating_attitude' => $this->distribution(
                $assessments->pluck('cheating_attitude'),
                $teacher['agreement_scale']
            ),
            'textbook_awareness' => $this->distribution(
                $assessments->pluck('textbook_awareness'),
                $teacher['textbook_awareness']
            ),
            'competencies' => $this->competencyBlock(
                $assessments,
                $teacher['competencies'],
                $teacher['familiarity_scale']
            ),
            'training_relevance' => $this->distribution(
                $assessments->pluck('training_relevance'),
                $teacher['training_relevance_scale']
            ),
            'training_practical' => $this->distribution(
                $assessments->pluck('training_practical'),
                $teacher['training_practical_scale']
            ),
            'training_useful_apps' => $assessments
                ->pluck('training_useful_apps')
                ->filter()
                ->values()
                ->all(),
            'training_support' => $assessments
                ->pluck('training_support')
                ->filter()
                ->values()
                ->all(),
        ];
    }

    /**
     * Matched pre/post comparison. Only participants with both assessments
     * contribute to these figures.
     *
     * @param  Collection<int, array{pre: TimeTeacherAssessment, post: TimeTeacherAssessment}>  $pairs
     * @return array<string, mixed>
     */
    public function comparison(Collection $pairs): array
    {
        $teacher = config('time.teacher');
        $competencies = [];

        foreach ($teacher['competencies'] as $number => $competency) {
            $preValues = [];
            $postValues = [];
            $improved = 0;
            $declined = 0;
            $unchanged = 0;

            foreach ($pairs as $pair) {
                $before = $pair['pre']->{$competency['key']};
                $after = $pair['post']->{$competency['key']};

                if ($before === null || $after === null) {
                    continue;
                }

                $before = (int) $before;
                $after = (int) $after;

                $preValues[] = $before;
                $postValues[] = $after;

                if ($after > $before) {
                    $improved++;
                } elseif ($after < $before) {
                    $declined++;
                } else {
                    $unchanged++;
                }
            }

            $n = count($preValues);
            $pre = collect($preValues);
            $post = collect($postValues);
            $preMean = $this->mean($pre);
            $postMean = $this->mean($post);

            $competencies[$number] = [
                'label' => $competency['label'],
                'number' => $number,
                'n' => $n,
                'pre_mean' => $preMean,
                'post_mean' => $postMean,
                'delta' => $preMean !== null && $postMean !== null
                    ? round($postMean - $preMean, 2)
                    : null,
                'improved' => $improved,
                'declined' => $declined,
                'unchanged' => $unchanged,
                'improved_pct' => $n > 0 ? round(($improved / $n) * 100, 1) : 0.0,
                'declined_pct' => $n > 0 ? round(($declined / $n) * 100, 1) : 0.0,
                'distribution_before' => $this->distribution($preValues, $teacher['familiarity_scale']),
                'distribution_after' => $this->distribution($postValues, $teacher['familiarity_scale']),
            ];
        }

        $participantDeltas = [];
        $allBefore = [];
        $allAfter = [];

        foreach ($pairs as $pair) {
            $beforeValues = [];
            $afterValues = [];

            foreach ($teacher['competencies'] as $competency) {
                $before = $pair['pre']->{$competency['key']};
                $after = $pair['post']->{$competency['key']};

                if ($before !== null && $after !== null) {
                    $beforeValues[] = (int) $before;
                    $afterValues[] = (int) $after;
                }
            }

            if ($beforeValues === []) {
                continue;
            }

            $beforeMean = array_sum($beforeValues) / count($beforeValues);
            $afterMean = array_sum($afterValues) / count($afterValues);

            $allBefore[] = $beforeMean;
            $allAfter[] = $afterMean;
            $participantDeltas[] = $afterMean - $beforeMean;
        }

        $overallBefore = $this->mean(collect($allBefore));
        $overallAfter = $this->mean(collect($allAfter));

        return [
            'pairs' => $pairs->count(),
            'competencies' => $competencies,
            'overall_pre_mean' => $overallBefore,
            'overall_post_mean' => $overallAfter,
            'overall_delta' => $overallBefore !== null && $overallAfter !== null
                ? round($overallAfter - $overallBefore, 2)
                : null,
            'participants_improved' => collect($participantDeltas)->filter(fn ($delta) => $delta > 0)->count(),
            'participants_declined' => collect($participantDeltas)->filter(fn ($delta) => $delta < 0)->count(),
            'participants_unchanged' => collect($participantDeltas)->filter(fn ($delta) => $delta == 0)->count(),
        ];
    }

    /**
     * Student paper-survey profile. Self-reported confidence only.
     *
     * @param  Collection<int, TimeStudentAssessment>  $assessments
     * @return array<string, mixed>
     */
    public function studentProfile(Collection $assessments): array
    {
        $student = config('time.student');
        $calculatorModels = config('time.calculator_models');

        return [
            'n' => $assessments->count(),
            'by_level' => $this->distribution($assessments->pluck('level'), $student['levels']),
            'by_sex' => $this->distribution($assessments->pluck('sex'), $student['sex']),
            'by_programme' => $this->distribution(
                $assessments->map(fn (TimeStudentAssessment $assessment) => $assessment->programme?->name),
                []
            ),
            'by_school' => $this->distribution(
                $assessments->map(fn (TimeStudentAssessment $assessment) => $assessment->school?->name),
                []
            ),
            'started_level' => $this->distribution(
                $assessments->pluck('started_level'),
                $student['started_levels']
            ),
            'still_using_shs1_calculator' => $this->distribution(
                $assessments->map(fn (TimeStudentAssessment $assessment) => $assessment->still_using_shs1_calculator === null
                    ? null
                    : ($assessment->still_using_shs1_calculator ? 'yes' : 'no')),
                ['yes' => 'Yes', 'no' => 'No']
            ),
            'calculator_fate' => $this->distribution(
                $assessments->pluck('calculator_fate'),
                $student['calculator_fates']
            ),
            'current_calculator_model' => $this->distribution(
                $assessments->pluck('current_calculator_model'),
                $calculatorModels
            ),
            'wassce_calculator_model' => $this->distribution(
                $assessments->pluck('wassce_calculator_model'),
                $calculatorModels
            ),
            'wassce_section' => $this->distribution(
                $assessments->pluck('wassce_section'),
                $student['wassce_sections']
            ),
            'competencies' => $this->competencyBlock(
                $assessments,
                $student['competencies'],
                $student['confidence_scale']
            ),
        ];
    }

    private function mean(Collection $values): ?float
    {
        if ($values->isEmpty()) {
            return null;
        }

        return round((float) $values->avg(), 2);
    }

    private function median(Collection $values): ?float
    {
        if ($values->isEmpty()) {
            return null;
        }

        $sorted = $values->sort()->values();
        $count = $sorted->count();
        $middle = intdiv($count, 2);

        if ($count % 2 === 1) {
            return round((float) $sorted[$middle], 2);
        }

        return round(((float) $sorted[$middle - 1] + (float) $sorted[$middle]) / 2, 2);
    }

    private function standardDeviation(Collection $values): ?float
    {
        $count = $values->count();

        if ($count < 2) {
            return $count === 1 ? 0.0 : null;
        }

        $mean = (float) $values->avg();
        $sum = $values->sum(fn ($value) => ((float) $value - $mean) ** 2);

        return round(sqrt($sum / ($count - 1)), 2);
    }
}
