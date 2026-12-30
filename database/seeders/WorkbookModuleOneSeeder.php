<?php

namespace Database\Seeders;

use App\Models\CurriculumContent;
use App\Models\GameQuestion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class WorkbookModuleOneSeeder extends Seeder
{
    /**
     * Import the reviewed Module 1 workbook questions into the game bank.
     *
     * The import is idempotent: running it again updates the same questions
     * instead of creating duplicates.
     */
    public function run(): void
    {
        $path = database_path('seeders/data/workbook-module-1-questions.json');

        if (! File::exists($path)) {
            $this->command?->warn(
                'Private workbook question bank not found. Skipping WorkbookModuleOneSeeder.'
            );

            return;
        }

        $questions = json_decode(
            File::get($path),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $validContentIds = CurriculumContent::query()
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        DB::transaction(function () use ($questions, $validContentIds) {
            foreach ($questions as $index => $question) {
                $position = $index + 1;

                if (
                    ! isset($question['options'])
                    || count($question['options']) !== 4
                ) {
                    throw new \RuntimeException(
                        "Workbook question {$position} must have exactly four options."
                    );
                }

                if (
                    ! in_array(
                        $question['correct_answer'],
                        $question['options'],
                        true
                    )
                ) {
                    throw new \RuntimeException(
                        "Workbook question {$position} has a correct answer that is not one of its options."
                    );
                }

                if (
                    ! in_array(
                        (int) $question['curriculum_content_id'],
                        $validContentIds,
                        true
                    )
                ) {
                    throw new \RuntimeException(
                        "Workbook question {$position} has an unknown curriculum_content_id."
                    );
                }

                GameQuestion::updateOrCreate(
                    [
                        'game_type' => $question['game_type'],
                        'question' => $question['question'],
                    ],
                    [
                        'subject' => $question['subject'],
                        'class_level' => $question['class_level'],
                        'curriculum_content_id' => (int) $question['curriculum_content_id'],
                        'topic' => $question['topic'],
                        'difficulty' => $question['difficulty'],
                        'options' => $question['options'],
                        'correct_answer' => $question['correct_answer'],
                        'explanation' => $question['explanation'],
                        'source_guidance' => $question['source_guidance'],
                        'button_sequence' => $question['button_sequence'] ?? [],
                        'is_active' => true,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | RETIRE SUPERSEDED AI QUESTIONS
            |--------------------------------------------------------------------------
            |
            | These three keyboard questions were found to be wrong or ambiguous
            | when checked against the textbook and the official Casio manual:
            |
            | 568 - fraction 3/4 had two valid entry sequences
            | 569 - displayed a raw ["square"] token in the question text
            | 570 - said SHIFT + square gives square root; it gives x³
            |
            | The reviewed replacements are in the JSON import above.
            |
            */
            GameQuestion::query()
                ->whereIn('id', [568, 569, 570])
                ->update(['is_active' => false]);
        });

        $this->command?->info(
            'Workbook Module 1 imported: '.count($questions).' reviewed questions.'
        );
    }
}
