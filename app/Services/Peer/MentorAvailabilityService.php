<?php

namespace App\Services\Peer;

use App\Models\Peer\AvailabilitySlot;
use App\Models\Peer\PeerProfile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MentorAvailabilityService
{
    public const TIME_RANGES = [
        'morning' => ['08:00', '12:00'],
        'afternoon' => ['12:00', '16:00'],
        'evening' => ['16:00', '20:00'],
    ];

    public const DAY_NUMBERS = [
        'Mon' => 1,
        'Tue' => 2,
        'Wed' => 3,
        'Thu' => 4,
        'Fri' => 5,
        'Sat' => 6,
        'Sun' => 7,
    ];

    public function sync(PeerProfile $profile, array $days, array $times): void
    {
        $days = array_values(array_intersect($days, array_keys(self::DAY_NUMBERS)));
        $times = array_values(array_intersect($times, array_keys(self::TIME_RANGES)));

        DB::transaction(function () use ($profile, $days, $times) {
            $profile->availabilitySlots()->delete();

            foreach ($days as $day) {
                foreach ($times as $time) {
                    [$start, $end] = self::TIME_RANGES[$time];

                    AvailabilitySlot::create([
                        'user_id' => $profile->user_id,
                        'peer_profile_id' => $profile->id,
                        'day_of_week' => self::DAY_NUMBERS[$day],
                        'start_time' => $start,
                        'end_time' => $end,
                        'is_active' => true,
                    ]);
                }
            }

            $profile->update([
                'availability_preferences' => ($days === [] && $times === [])
                    ? null
                    : ['days' => $days, 'times' => $times],
                'last_active_at' => now(),
            ]);
        });
    }

    public function windowsFor(?string $day, ?string $time): array
    {
        $dayNumber = $day ? (self::DAY_NUMBERS[$day] ?? null) : null;
        $range = $time ? (self::TIME_RANGES[$time] ?? null) : null;

        return [$dayNumber, $range];
    }

    public function overlaps(?array $preferences, Carbon $start, Carbon $end): bool
    {
        if (! $preferences) {
            return false;
        }

        $dayKey = array_search((int) $start->dayOfWeekIso, self::DAY_NUMBERS, true);

        if ($dayKey === false || ! in_array($dayKey, $preferences['days'] ?? [], true)) {
            return false;
        }

        foreach ($preferences['times'] ?? [] as $time) {
            [$rangeStart, $rangeEnd] = self::TIME_RANGES[$time] ?? [null, null];

            if (! $rangeStart) {
                continue;
            }

            $windowStart = $start->copy()->setTimeFromTimeString($rangeStart);
            $windowEnd = $start->copy()->setTimeFromTimeString($rangeEnd);

            if ($start->lt($windowEnd) && $end->gt($windowStart)) {
                return true;
            }
        }

        return false;
    }
}
