<?php

namespace App\Rules\Peer;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidHandle implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $handle = mb_strtolower((string) $value);
        $min = (int) config('peer.handle_min', 3);
        $max = (int) config('peer.handle_max', 24);

        if (mb_strlen($handle) < $min || mb_strlen($handle) > $max) {
            $fail("Your handle must be between {$min} and {$max} characters.");

            return;
        }

        if (! preg_match('/^[a-z0-9](?:[a-z0-9_-]*[a-z0-9])?$/', $handle)) {
            $fail('Use only letters, numbers, hyphens and underscores. Start and end with a letter or number.');

            return;
        }

        if (in_array($handle, config('peer.reserved_handles', []), true)) {
            $fail('That handle is reserved. Please choose another one.');
        }
    }
}
