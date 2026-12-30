<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class EncryptedDate implements CastsAttributes
{
    /**
     * Decrypt and parse a stored date of birth.
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            $plain = Crypt::decryptString($value);

            return Carbon::parse($plain)->startOfDay();
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Encrypt a date for storage. Only the date portion is retained.
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $date = $value instanceof \DateTimeInterface
            ? Carbon::instance($value)
            : Carbon::parse((string) $value);

        return Crypt::encryptString($date->toDateString());
    }
}
