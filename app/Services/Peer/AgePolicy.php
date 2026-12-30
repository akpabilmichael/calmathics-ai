<?php

namespace App\Services\Peer;

use Illuminate\Support\Carbon;

class AgePolicy
{
    public function __construct(protected PeerSettings $settings) {}

    public function age(Carbon|string|null $dateOfBirth): ?int
    {
        if ($dateOfBirth === null || $dateOfBirth === '') {
            return null;
        }

        $date = $dateOfBirth instanceof Carbon
            ? $dateOfBirth
            : Carbon::parse($dateOfBirth);

        return $date->age;
    }

    public function isMinor(Carbon|string|null $dateOfBirth): bool
    {
        $age = $this->age($dateOfBirth);

        return $age !== null && $age < $this->guardianConsentAge();
    }

    public function minimumAge(): int
    {
        return $this->settings->minimumAge();
    }

    public function guardianConsentAge(): int
    {
        return $this->settings->guardianConsentAge();
    }
}
