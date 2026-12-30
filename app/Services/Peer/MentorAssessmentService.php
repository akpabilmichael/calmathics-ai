<?php

namespace App\Services\Peer;

use App\Models\CurriculumSubject;
use App\Models\GameQuestion;
use Illuminate\Support\Collection;

class MentorAssessmentService
{
    public const MINIMUM_QUESTIONS = 5;

    public const QUESTION_LIMIT = 10;

    public function questionsFor(CurriculumSubject $subject): Collection
    {
        return GameQuestion::query()
            ->where('subject', $subject->slug)
            ->where('is_active', true)
            ->whereNotNull('options')
            ->whereNotNull('correct_answer')
            ->inRandomOrder()
            ->limit(self::QUESTION_LIMIT)
            ->get();
    }

    public function canAutoAssess(CurriculumSubject $subject): bool
    {
        return $this->questionsFor($subject)->count() >= self::MINIMUM_QUESTIONS;
    }

    /**
     * @param  Collection<int, GameQuestion>  $questions
     * @param  array<int, string|int>  $answers
     * @return array{correct:int,total:int,percent:float}
     */
    public function score(Collection $questions, array $answers): array
    {
        $correct = 0;
        $total = $questions->count();

        foreach ($questions as $question) {
            $selected = $answers[$question->id] ?? null;

            if ($selected === null) {
                continue;
            }

            $selected = trim((string) $selected);
            $options = $question->options;

            if (is_string($options)) {
                $options = json_decode($options, true) ?? [];
            }

            if (! is_array($options) || ! array_key_exists($selected, $options)) {
                continue;
            }

            $correctAnswer = trim((string) $question->correct_answer);
            $selectedText = trim((string) $options[$selected]);

            if (strcasecmp($selected, $correctAnswer) === 0
                || ($correctAnswer !== '' && strcasecmp($selectedText, $correctAnswer) === 0)) {
                $correct++;
            }
        }

        $percent = $total > 0 ? round(($correct / $total) * 100, 2) : 0.0;

        return ['correct' => $correct, 'total' => $total, 'percent' => $percent];
    }
}
