<?php

namespace Database\Factories\Peer;

use App\Enums\Peer\SchoolRequestStatus;
use App\Models\Peer\SchoolRequest;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolRequest>
 */
class SchoolRequestFactory extends Factory
{
    protected $model = SchoolRequest::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->verified(),
            'peer_profile_id' => null,
            'proposed_name' => fake()->unique()->company().' Senior High School',
            'region_id' => Region::factory(),
            'district' => fake()->city(),
            'status' => SchoolRequestStatus::Pending,
        ];
    }
}
