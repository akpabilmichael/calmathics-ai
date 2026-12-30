<?php

namespace App\Models\Peer;

use App\Enums\Peer\SchoolVerificationMethod;
use App\Enums\Peer\VerificationStatus;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolVerification extends Model
{
    use HasFactory;

    protected $table = 'peer_school_verifications';

    protected $fillable = [
        'peer_profile_id',
        'user_id',
        'school_id',
        'method',
        'evidence_path',
        'original_filename',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
    ];

    protected $casts = [
        'method' => SchoolVerificationMethod::class,
        'status' => VerificationStatus::class,
        'reviewed_at' => 'datetime',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PeerProfile::class, 'peer_profile_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', VerificationStatus::Pending->value);
    }
}
