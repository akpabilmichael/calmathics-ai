<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\GroupStatus;
use App\Enums\Peer\GroupVisibility;
use App\Models\CurriculumSubject;
use App\Models\Peer\StudyGroup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyGroup>
 */
class StudyGroupFactory extends Factory
{
    protected $model = StudyGroup::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true).' Study Group';

        return [
            'owner_id' => User::factory()->verified(),
            'curriculum_subject_id' => CurriculumSubject::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'description' => fake()->paragraph(),
            'objectives' => fake()->paragraph(),
            'visibility' => GroupVisibility::Public,
            'status' => GroupStatus::Active,
            'max_members' => 30,
        ];
    }
}
