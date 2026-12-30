<?php

namespace App\Services\Peer;

use App\Enums\Peer\GuardianVerificationMethod;
use App\Enums\Peer\ParticipationStatus;
use App\Models\Peer\GuardianConsent;
use App\Models\Peer\PeerProfile;
use Illuminate\Support\Facades\DB;

class GuardianConsentService
{
    public function __construct(protected PeerSettings $settings) {}

    /**
     * Record a new consent and retire the previous active record.
     */
    public function record(
        PeerProfile $profile,
        array $data,
        GuardianVerificationMethod $method = GuardianVerificationMethod::SelfDeclared
    ): GuardianConsent {
        return DB::transaction(function () use ($profile, $data, $method) {
            GuardianConsent::query()
                ->where('peer_profile_id', $profile->id)
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);

            $consent = GuardianConsent::create([
                'user_id' => $profile->user_id,
                'peer_profile_id' => $profile->id,
                'guardian_name' => $data['guardian_name'],
                'relationship' => $data['guardian_relationship'] ?? $data['relationship'] ?? 'Guardian',
                'guardian_contact' => $data['guardian_contact'],
                'consent_version' => $data['consent_version'] ?? $this->settings->conductVersion(),
                'consented_at' => now(),
                'verification_method' => $method,
                'ip_hash' => $this->ipHash(),
            ]);

            if ($profile->participation_status === ParticipationStatus::PendingConsent) {
                $profile->forceFill([
                    'participation_status' => ParticipationStatus::Active,
                    'onboarding_completed_at' => $profile->onboarding_completed_at ?? now(),
                ])->save();
            }

            return $consent;
        });
    }

    protected function ipHash(): ?string
    {
        if (app()->runningInConsole()) {
            return null;
        }

        $ip = request()->ip();

        if (! $ip) {
            return null;
        }

        return hash_hmac('sha256', $ip, (string) config('app.key'));
    }
}
