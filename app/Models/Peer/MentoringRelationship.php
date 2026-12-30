<?php

namespace App\Models\Peer;

use App\Enums\Peer\MentoringRelationshipStatus;
use App\Models\CurriculumSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MentoringRelationship extends Model
{
    use HasFactory;

    protected $table = 'peer_mentoring_relationships';

    protected $fillable = [
        'mentor_id',
        'mentee_id',
        'curriculum_subject_id',
        'request_id',
        'status',
        'started_at',
        'ended_at',
    ];

    protected $casts = [
        'status' => MentoringRelationshipStatus::class,
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function mentee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentee_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(MentoringRequest::class, 'request_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(MentoringSession::class, 'relationship_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', MentoringRelationshipStatus::Active->value);
    }

    public function isParticipant(User $user): bool
    {
        return in_array($user->id, [$this->mentor_id, $this->mentee_id], true);
    }
}
