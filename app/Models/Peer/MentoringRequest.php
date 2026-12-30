<?php

namespace App\Models\Peer;

use App\Enums\Peer\MentoringRequestStatus;
use App\Models\CurriculumSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MentoringRequest extends Model
{
    use HasFactory;

    protected $table = 'peer_mentoring_requests';

    protected $fillable = [
        'mentee_id',
        'mentor_id',
        'curriculum_subject_id',
        'topic',
        'message',
        'preferred_format',
        'preferred_times',
        'status',
        'responded_at',
        'decline_reason',
    ];

    protected $casts = [
        'preferred_times' => 'array',
        'status' => MentoringRequestStatus::class,
        'responded_at' => 'datetime',
    ];

    public function mentee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentee_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function relationship(): HasOne
    {
        return $this->hasOne(MentoringRelationship::class, 'request_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', MentoringRequestStatus::Pending->value);
    }

    public function isParticipant(User $user): bool
    {
        return in_array($user->id, [$this->mentee_id, $this->mentor_id], true);
    }
}
