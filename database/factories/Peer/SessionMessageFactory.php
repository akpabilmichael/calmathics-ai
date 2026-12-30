<?php

namespace Database\Factories\Peer;

use App\Models\Peer\MentoringSession;
use App\Models\Peer\SessionMessage;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SessionMessage>
 */
class SessionMessageFactory extends Factory
{
    protected $model = SessionMessage::class;

    public function definition(): array
    {
        return [
            'session_id' => MentoringSession::factory(),
            'sender_id' => User::factory()->verified(),
            'body' => fake()->paragraph(),
            'type' => 'text',
            'moderated_status' => 'visible',
        ];
    }
}
