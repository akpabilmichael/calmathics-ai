<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\MentorApplicationStatus;
use App\Models\Peer\MentorApplication;
use App\Models\Peer\PeerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MentorApplication>
 */
class MentorApplicationFactory extends Factory
{
    protected $model = MentorApplication::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->verified(),
            'peer_profile_id' => PeerProfile::factory(),
            'motivation' => fake()->paragraph(),
            'academic_strengths' => fake()->paragraph(),
            'experience' => null,
            'availability' => ['days' => ['Mon', 'Wed'], 'times' => ['evening']],
            'status' => MentorApplicationStatus::Submitted,
            'attempts' => 1,
            'submitted_at' => now(),
        ];
    }
}
