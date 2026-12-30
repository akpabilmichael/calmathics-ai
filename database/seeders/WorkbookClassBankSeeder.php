<?php

namespace Database\Seeders;

use App\Models\CurriculumContent;
use App\Models\GameQuestion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class WorkbookClassBankSeeder extends Seeder
{
    /**
     * Import one reviewed workbook question set for each class level.
     *
     * The questions are calculation-focused and are used by Calculator Race.
     * Each set is mapped to a class level and subject so it does not leak
     * into a different curriculum.
     */
    public function run(): void
    {
        $path = database_path('seeders/data/workbook-class-bank-questions.json');

        if (! File::exists($path)) {
            $this->command?->warn(
                'Private workbook question bank not found. Skipping WorkbookClassBankSeeder.'
            );

            return;
        }

        $questions = json_decode(
            File::get($path),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        $content = CurriculumContent::query()
            ->get()
            ->keyBy('id');

        DB::transaction(function () use ($questions, $content) {
            foreach ($questions as $index => $question) {
                $position = $index + 1;

                if (
                    ! isset($question['options'])
                    || count($question['options']) !== 4
                ) {
                    throw new \RuntimeException(
                        "Class-bank question {$position} must have exactly four options."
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
                        "Class-bank question {$position} has a correct answer that is not one of its options."
                    );
                }

                $curriculum = $content->get((int) $question['curriculum_content_id']);

                if (! $curriculum) {
                    throw new \RuntimeException(
                        "Class-bank question {$position} has an unknown curriculum_content_id."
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
        });

        $this->command?->info(
            'Workbook class bank imported: '.count($questions).' reviewed questions.'
        );
    }
}
