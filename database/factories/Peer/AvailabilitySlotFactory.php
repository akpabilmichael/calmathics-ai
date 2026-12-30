<?php

namespace Database\Factories\Peer;

use App\Models\Peer\AvailabilitySlot;
use App\Models\Peer\PeerProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AvailabilitySlot>
 */
class AvailabilitySlotFactory extends Factory
{
    protected $model = AvailabilitySlot::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->verified(),
            'peer_profile_id' => PeerProfile::factory(),
            'day_of_week' => 1,
            'start_time' => '16:00',
            'end_time' => '20:00',
            'is_active' => true,
        ];
    }
}
