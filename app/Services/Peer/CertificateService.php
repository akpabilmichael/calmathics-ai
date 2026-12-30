<?php

namespace App\Services\Peer;

use App\Enums\Peer\CertificateStatus;
use App\Enums\Peer\CertificateType;
use App\Enums\Peer\ProgressEventType;
use App\Models\Peer\Certificate;
use App\Models\Peer\PeerProfile;
use App\Models\Peer\ProgressEvent;
use App\Models\User;
use App\Notifications\Peer\CertificateIssued;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CertificateService
{
    public function issue(User $user, User $admin, array $data): Certificate
    {
        $type = CertificateType::from($data['type']);

        $certificate = DB::transaction(function () use ($user, $admin, $data, $type) {
            $certificate = Certificate::create([
                'user_id' => $user->id,
                'type' => $type,
                'title' => $data['title'] ?? $type->label(),
                'certificate_number' => $this->uniqueNumber(),
                'verification_token' => Str::random(48),
                'issued_by' => $admin->id,
                'issued_at' => now(),
                'period_start' => $data['period_start'] ?? null,
                'period_end' => $data['period_end'] ?? null,
                'sessions_count' => $data['sessions_count'] ?? ($user->peerProfile?->sessions_completed ?? 0),
                'status' => CertificateStatus::Issued,
                'metadata' => [
                    'display_name' => $user->peerProfile?->display_name,
                    'school' => $user->peerProfile?->school?->name,
                ],
            ]);

            ProgressEvent::create([
                'user_id' => $user->id,
                'type' => ProgressEventType::CertificateIssued,
                'source_type' => $certificate->getMorphClass(),
                'source_id' => $certificate->id,
                'metadata' => ['type' => $type->value, 'title' => $certificate->title],
                'occurred_at' => now(),
            ]);

            return $certificate;
        });

        $user->notify(new CertificateIssued($certificate));

        return $certificate;
    }

    public function revoke(Certificate $certificate, User $admin, string $reason): void
    {
        $certificate->update([
            'status' => CertificateStatus::Revoked,
            'revoked_at' => now(),
            'revoked_reason' => $reason,
        ]);
    }

    /**
     * Mentors who meet a practical certificate threshold.
     */
    public function eligibleMentors()
    {
        return PeerProfile::query()
            ->mentors()
            ->with(['user', 'school', 'region'])
            ->where('sessions_completed', '>=', 10)
            ->orderByDesc('sessions_completed')
            ->orderByDesc('rating_avg')
            ->get();
    }

    public function verify(string $token): ?Certificate
    {
        return Certificate::query()
            ->with(['user.peerProfile'])
            ->where('verification_token', $token)
            ->first();
    }

    protected function uniqueNumber(): string
    {
        do {
            $number = 'CM-PL-'.now()->format('Y').'-'.Str::upper(Str::random(6));
        } while (Certificate::query()->where('certificate_number', $number)->exists());

        return $number;
    }
}
