<?php

namespace App\Rules\Peer;

use App\Services\Peer\PeerSettings;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;
use Throwable;

class MinimumAge implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        try {
            $age = Carbon::parse((string) $value)->age;
        } catch (Throwable) {
            $fail('Please enter a valid date of birth.');

            return;
        }

        $minimum = app(PeerSettings::class)->minimumAge();

        if ($age < $minimum) {
            $fail("You must be at least {$minimum} years old to join Peer Learning.");
        }
    }
}
