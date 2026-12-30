<?php

namespace App\Models\Peer;

use App\Enums\Peer\CertificateStatus;
use App\Enums\Peer\CertificateType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $table = 'peer_certificates';

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'certificate_number',
        'verification_token',
        'issued_by',
        'issued_at',
        'period_start',
        'period_end',
        'sessions_count',
        'status',
        'revoked_at',
        'revoked_reason',
        'metadata',
    ];

    protected $casts = [
        'type' => CertificateType::class,
        'status' => CertificateStatus::class,
        'issued_at' => 'datetime',
        'period_start' => 'date',
        'period_end' => 'date',
        'sessions_count' => 'integer',
        'revoked_at' => 'datetime',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function scopeIssued($query)
    {
        return $query->where('status', CertificateStatus::Issued->value);
    }

    public function isIssued(): bool
    {
        return $this->status === CertificateStatus::Issued;
    }

    public function verificationUrl(): string
    {
        return route('peer.certificates.verify', $this->verification_token);
    }
}
