<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\MentorStatus;
use App\Enums\Peer\ParticipantType;
use App\Enums\Peer\ParticipationStatus;
use App\Enums\Peer\SchoolVerificationStatus;
use App\Enums\Peer\ShsLevel;
use App\Models\Peer\PeerProfile;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PeerProfile>
 */
class PeerProfileFactory extends Factory
{
    protected $model = PeerProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->verified(),
            'participant_type' => ParticipantType::Student,
            'display_name' => fake()->firstName().' '.fake()->lastName(),
            'handle' => fake()->unique()->bothify('student-####??'),
            'school_id' => null,
            'region_id' => Region::factory(),
            'shs_level' => ShsLevel::Shs1,
            'academic_programme_id' => null,
            'date_of_birth' => now()->subYears(16)->subDays(20)->toDateString(),
            'bio' => null,
            'availability_preferences' => null,
            'participation_status' => ParticipationStatus::Active,
            'school_verification_status' => SchoolVerificationStatus::Unverified,
            'mentor_status' => MentorStatus::None,
            'is_accepting_requests' => false,
            'max_mentees' => 5,
            'points_balance' => 0,
            'onboarding_completed_at' => now(),
        ];
    }

    public function minor(): static
    {
        return $this->state(fn () => [
            'date_of_birth' => now()->subYears(15)->subDays(20)->toDateString(),
        ]);
    }

    public function teacherSupporter(): static
    {
        return $this->state(fn () => [
            'participant_type' => ParticipantType::TeacherSupporter,
            'shs_level' => null,
            'date_of_birth' => null,
            'academic_programme_id' => null,
        ]);
    }

    public function pendingConsent(): static
    {
        return $this->state(fn () => [
            'participation_status' => ParticipationStatus::PendingConsent,
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn () => [
            'participation_status' => ParticipationStatus::Suspended,
        ]);
    }
}
