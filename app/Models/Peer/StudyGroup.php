<?php

namespace App\Models\Peer;

use App\Enums\Peer\GroupMemberRole;
use App\Enums\Peer\GroupStatus;
use App\Enums\Peer\GroupVisibility;
use App\Models\CurriculumSubject;
use App\Models\Region;
use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudyGroup extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'peer_study_groups';

    protected $fillable = [
        'owner_id',
        'curriculum_subject_id',
        'name',
        'slug',
        'description',
        'objectives',
        'school_id',
        'region_id',
        'visibility',
        'status',
        'max_members',
        'meeting_schedule',
    ];

    protected $casts = [
        'visibility' => GroupVisibility::class,
        'status' => GroupStatus::class,
        'max_members' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(StudyGroupMember::class, 'peer_study_group_id');
    }

    public function activeMembers(): HasMany
    {
        return $this->members()->where('status', 'active');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(StudyGroupPost::class, 'peer_study_group_id');
    }

    public function invites(): HasMany
    {
        return $this->hasMany(StudyGroupInvite::class, 'peer_study_group_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', GroupStatus::Active->value);
    }

    public function scopePublic($query)
    {
        return $query->where('visibility', GroupVisibility::Public->value);
    }

    public function isMember(User $user): bool
    {
        return $this->members()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();
    }

    public function memberRole(User $user): ?GroupMemberRole
    {
        $member = $this->members()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        return $member?->role;
    }

    public function isOwner(User $user): bool
    {
        return $this->owner_id === $user->id;
    }

    public function canModerate(User $user): bool
    {
        return $this->isOwner($user) || $this->memberRole($user)?->canModerate();
    }

    public function isFull(): bool
    {
        return $this->activeMembers()->count() >= $this->max_members;
    }

    public function membershipFor(User $user): ?StudyGroupMember
    {
        return $this->members()->where('user_id', $user->id)->first();
    }
}
