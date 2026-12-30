<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\MentorSubjectStatus;
use App\Models\CurriculumSubject;
use App\Models\Peer\MentorSubject;
use App\Models\Peer\PeerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MentorSubject>
 */
class MentorSubjectFactory extends Factory
{
    protected $model = MentorSubject::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->verified(),
            'peer_profile_id' => PeerProfile::factory(),
            'curriculum_subject_id' => CurriculumSubject::factory(),
            'status' => MentorSubjectStatus::Approved,
            'approved_at' => now(),
        ];
    }
}
