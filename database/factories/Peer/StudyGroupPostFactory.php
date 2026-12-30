<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\ContentStatus;
use App\Enums\Peer\GroupPostType;
use App\Models\Peer\StudyGroup;
use App\Models\Peer\StudyGroupPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyGroupPost>
 */
class StudyGroupPostFactory extends Factory
{
    protected $model = StudyGroupPost::class;

    public function definition(): array
    {
        return [
            'peer_study_group_id' => StudyGroup::factory(),
            'author_id' => User::factory()->verified(),
            'body' => fake()->paragraph(),
            'type' => GroupPostType::Discussion,
            'status' => ContentStatus::Visible,
        ];
    }
}
