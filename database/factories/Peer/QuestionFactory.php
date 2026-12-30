<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\QuestionStatus;
use App\Models\CurriculumSubject;
use App\Models\Peer\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->verified(),
            'curriculum_subject_id' => CurriculumSubject::factory(),
            'title' => fake()->sentence(8),
            'body' => fake()->paragraph(),
            'status' => QuestionStatus::Open,
        ];
    }
}
