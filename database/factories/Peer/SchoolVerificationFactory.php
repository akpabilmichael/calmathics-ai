<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\SchoolVerificationMethod;
use App\Enums\Peer\VerificationStatus;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\SchoolVerification;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolVerification>
 */
class SchoolVerificationFactory extends Factory
{
    protected $model = SchoolVerification::class;

    public function definition(): array
    {
        return [
            'peer_profile_id' => PeerProfile::factory(),
            'user_id' => User::factory()->verified(),
            'school_id' => School::factory(),
            'method' => SchoolVerificationMethod::Document,
            'evidence_path' => 'peer/verifications/1/example.pdf',
            'original_filename' => 'school-id.pdf',
            'status' => VerificationStatus::Pending,
        ];
    }
}
