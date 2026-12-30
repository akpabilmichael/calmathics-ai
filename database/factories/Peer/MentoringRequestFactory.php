<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\MentoringRequestStatus;
use App\Models\CurriculumSubject;
use App\Models\Peer\MentoringRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MentoringRequest>
 */
class MentoringRequestFactory extends Factory
{
    protected $model = MentoringRequest::class;

    public function definition(): array
    {
        return [
            'mentee_id' => User::factory()->verified(),
            'mentor_id' => User::factory()->verified(),
            'curriculum_subject_id' => CurriculumSubject::factory(),
            'topic' => fake()->sentence(3),
            'message' => fake()->paragraph(),
            'preferred_format' => 'one_to_one',
            'preferred_times' => ['note' => 'Weekdays after school'],
            'status' => MentoringRequestStatus::Pending,
        ];
    }
}
