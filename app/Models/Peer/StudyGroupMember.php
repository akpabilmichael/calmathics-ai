<?php

namespace App\Models\Peer;

use App\Enums\Peer\GroupMemberRole;
use App\Enums\Peer\GroupMemberStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyGroupMember extends Model
{
    use HasFactory;

    protected $table = 'peer_study_group_members';

    protected $fillable = [
        'peer_study_group_id',
        'user_id',
        'role',
        'status',
        'joined_at',
        'invited_by',
    ];

    protected $casts = [
        'role' => GroupMemberRole::class,
        'status' => GroupMemberStatus::class,
        'joined_at' => 'datetime',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(StudyGroup::class, 'peer_study_group_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }
}
