<?php

namespace App\Models\Peer;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyGroupInvite extends Model
{
    use HasFactory;

    protected $table = 'peer_study_group_invites';

    protected $fillable = [
        'peer_study_group_id',
        'created_by',
        'token',
        'expires_at',
        'max_uses',
        'uses_count',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'max_uses' => 'integer',
        'uses_count' => 'integer',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(StudyGroup::class, 'peer_study_group_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isValid(): bool
    {
        return $this->uses_count < $this->max_uses
            && ($this->expires_at === null || $this->expires_at->isFuture());
    }
}
