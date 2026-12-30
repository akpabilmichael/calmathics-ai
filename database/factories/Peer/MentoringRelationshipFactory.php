<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Models\CurriculumSubject;
use App\Models\Peer\MentoringRelationship;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MentoringRelationship>
 */
class MentoringRelationshipFactory extends Factory
{
    protected $model = MentoringRelationship::class;

    public function definition(): array
    {
        return [
            'mentor_id' => User::factory()->verified(),
            'mentee_id' => User::factory()->verified(),
            'curriculum_subject_id' => CurriculumSubject::factory(),
            'status' => MentoringRelationshipStatus::Active,
            'started_at' => now(),
        ];
    }
}
