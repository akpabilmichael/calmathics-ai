<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\ContentStatus;
use App\Models\Peer\Answer;
use App\Models\Peer\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Answer>
 */
class AnswerFactory extends Factory
{
    protected $model = Answer::class;

    public function definition(): array
    {
        return [
            'peer_question_id' => Question::factory(),
            'user_id' => User::factory()->verified(),
            'body' => fake()->paragraph(),
            'status' => ContentStatus::Visible,
        ];
    }
}
