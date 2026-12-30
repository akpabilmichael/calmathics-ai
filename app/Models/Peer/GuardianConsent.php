<?php

namespace App\Models\Peer;

use App\Enums\Peer\GuardianVerificationMethod;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuardianConsent extends Model
{
    use HasFactory;

    protected $table = 'peer_guardian_consents';

    protected $fillable = [
        'user_id',
        'peer_profile_id',
        'guardian_name',
        'relationship',
        'guardian_contact',
        'consent_version',
        'consented_at',
        'verification_method',
        'verified_by',
        'verified_at',
        'revoked_at',
        'ip_hash',
    ];

    protected $casts = [
        'guardian_name' => 'encrypted',
        'guardian_contact' => 'encrypted',
        'consented_at' => 'datetime',
        'verified_at' => 'datetime',
        'revoked_at' => 'datetime',
        'verification_method' => GuardianVerificationMethod::class,
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PeerProfile::class, 'peer_profile_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isActive(): bool
    {
        return $this->revoked_at === null;
    }

    public function maskedContact(): ?string
    {
        $contact = trim((string) $this->guardian_contact);

        if ($contact === '') {
            return null;
        }

        if (str_contains($contact, '@')) {
            [$local, $domain] = explode('@', $contact, 2);

            return mb_substr($local, 0, 1).'***@'.$domain;
        }

        $digits = preg_replace('/\D/', '', $contact) ?: '';

        if (mb_strlen($digits) <= 4) {
            return '••••';
        }

        return str_repeat('•', max(0, mb_strlen($digits) - 4)).mb_substr($digits, -4);
    }
}
