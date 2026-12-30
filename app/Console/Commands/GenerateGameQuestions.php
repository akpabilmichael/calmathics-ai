<?php

namespace App\Console\Commands;

use App\GameQuestionGenerator;
use App\Models\GameQuestion;
use Illuminate\Console\Command;

class GenerateGameQuestions extends Command
{
    /*
    |--------------------------------------------------------------------------
    | COMMAND SIGNATURE
    |--------------------------------------------------------------------------
    */

    protected $signature = 'games:generate-questions
                            {--game=calculator_detective : Game type}
                            {--subject=core_mathematics : Subject}
                            {--class=basic_12 : Class level}
                            {--count=10 : Number of questions per difficulty}';

    /*
    |--------------------------------------------------------------------------
    | COMMAND DESCRIPTION
    |--------------------------------------------------------------------------
    */

    protected $description =
        'Generate curriculum-based questions for CalMathics games';

    /*
    |--------------------------------------------------------------------------
    | HANDLE COMMAND
    |--------------------------------------------------------------------------
    */

    public function handle(
        GameQuestionGenerator $generator
    ): int {

        $game = $this->option('game');

        $subject = $this->option('subject');

        $classLevel = $this->option('class');

        $count = (int) $this->option('count');

        if ($count < 1) {

            $this->error(
                'The question count must be at least 1.'
            );

            return self::FAILURE;
        }

        $levels = [
            'easy',
            'medium',
            'hard',
        ];

        foreach ($levels as $difficulty) {

            $this->info(
                "Generating {$count} {$difficulty} questions..."
            );

            try {

                $questions =
                    $generator->generateBatch(
                        $game,
                        $subject,
                        $classLevel,
                        $difficulty,
                        $count
                    );

                foreach ($questions as $question) {

                    GameQuestion::create([
                        'game_type' => $game,

                        'subject' => $subject,

                        'class_level' => $classLevel,

                        'curriculum_content_id' => $question['curriculum_content_id'],

                        'topic' => $question['topic'] ?? null,

                        'difficulty' => $question['difficulty'],

                        'question' => $question['question'],

                        'options' => $question['options'],

                        'correct_answer' => $question['correct_answer'],

                        'explanation' => $question['explanation'] ?? null,

                        'source_guidance' => null,

                        'button_sequence' => $question['button_sequence'] ?? [],

                        'is_active' => true,
                    ]);
                }

                $this->info(
                    "Saved {$count} {$difficulty} questions."
                );

            } catch (\Throwable $e) {

                $this->error(
                    "Failed to generate {$difficulty} questions."
                );

                $this->error(
                    $e->getMessage()
                );

                return self::FAILURE;
            }
        }

        $this->newLine();

        $this->info(
            "{$game} question bank generated successfully."
        );

        return self::SUCCESS;
    }
}
