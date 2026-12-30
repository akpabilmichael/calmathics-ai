<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\GuardianVerificationMethod;
use App\Models\Peer\GuardianConsent;
use App\Models\Peer\PeerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GuardianConsent>
 */
class GuardianConsentFactory extends Factory
{
    protected $model = GuardianConsent::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->verified(),
            'peer_profile_id' => PeerProfile::factory()->minor(),
            'guardian_name' => fake()->name(),
            'relationship' => 'Guardian',
            'guardian_contact' => fake()->numerify('024#######'),
            'consent_version' => '2026-11',
            'consented_at' => now(),
            'verification_method' => GuardianVerificationMethod::SelfDeclared,
        ];
    }
}
