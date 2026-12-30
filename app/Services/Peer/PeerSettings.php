<?php

namespace App\Services\Peer;

use App\Models\Peer\Setting;

class PeerSettings
{
    protected ?array $cache = null;

    /**
     * All settings as key => decoded value.
     */
    public function all(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        $this->cache = Setting::query()
            ->get()
            ->mapWithKeys(fn (Setting $setting) => [$setting->key => $setting->value])
            ->all();

        return $this->cache;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->all();

        if (array_key_exists($key, $settings)) {
            return $settings[$key];
        }

        return config('peer.'.$key, $default);
    }

    public function set(string $key, mixed $value, ?int $userId = null): void
    {
        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'updated_by' => $userId]
        );

        $this->cache = null;
    }

    public function feature(string $key): bool
    {
        return (bool) $this->get(
            'feature_'.$key,
            config('peer.features.'.$key, false)
        );
    }

    public function minimumAge(): int
    {
        return max(1, (int) $this->get('minimum_age', config('peer.minimum_age', 12)));
    }

    public function guardianConsentAge(): int
    {
        return max(1, (int) $this->get('guardian_consent_age', config('peer.guardian_consent_age', 18)));
    }

    public function conductVersion(): string
    {
        return (string) $this->get('conduct_policy_version', '2026-11');
    }

    public function forget(): void
    {
        $this->cache = null;
    }
}
