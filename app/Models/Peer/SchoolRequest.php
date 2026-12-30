<?php

namespace App\Models\Peer;

use App\Enums\Peer\SchoolRequestStatus;
use App\Models\Region;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolRequest extends Model
{
    use HasFactory;

    protected $table = 'peer_school_requests';

    protected $fillable = [
        'user_id',
        'peer_profile_id',
        'proposed_name',
        'region_id',
        'district',
        'evidence_path',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'created_school_id',
    ];

    protected $casts = [
        'status' => SchoolRequestStatus::class,
        'reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PeerProfile::class, 'peer_profile_id');
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function createdSchool(): BelongsTo
    {
        return $this->belongsTo(School::class, 'created_school_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', SchoolRequestStatus::Pending->value);
    }
}
