<?php

namespace App\Rules\Peer;

use App\Support\Peer\ContentGuard;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SafePeerText implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || trim($value) === '') {
            return;
        }

        $reason = app(ContentGuard::class)->reason($value);

        if ($reason !== null) {
            $fail($reason);
        }
    }
}
