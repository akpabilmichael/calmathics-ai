<?php

namespace App\Models\Peer;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BadgeAward extends Model
{
    use HasFactory;

    protected $table = 'peer_badge_awards';

    protected $fillable = [
        'badge_id',
        'user_id',
        'awarded_by',
        'evidence',
        'awarded_at',
    ];

    protected $casts = [
        'evidence' => 'array',
        'awarded_at' => 'datetime',
    ];

    public function badge(): BelongsTo
    {
        return $this->belongsTo(Badge::class, 'badge_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function awardedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'awarded_by');
    }
}
