<?php

namespace App\Models\Peer;

use App\Enums\Peer\SessionFormat;
use App\Enums\Peer\SessionRole;
use App\Enums\Peer\SessionStatus;
use App\Models\CurriculumSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MentoringSession extends Model
{
    use HasFactory;

    protected $table = 'peer_mentoring_sessions';

    protected $fillable = [
        'relationship_id',
        'request_id',
        'mentor_id',
        'created_by',
        'curriculum_subject_id',
        'title',
        'agenda',
        'scheduled_start_at',
        'scheduled_end_at',
        'duration_minutes',
        'format',
        'status',
        'mentor_confirmed_at',
        'mentee_confirmed_at',
        'completed_at',
        'cancelled_by',
        'cancellation_reason',
    ];

    protected $casts = [
        'scheduled_start_at' => 'datetime',
        'scheduled_end_at' => 'datetime',
        'format' => SessionFormat::class,
        'status' => SessionStatus::class,
        'mentor_confirmed_at' => 'datetime',
        'mentee_confirmed_at' => 'datetime',
        'completed_at' => 'datetime',
        'duration_minutes' => 'integer',
    ];

    public function relationship(): BelongsTo
    {
        return $this->belongsTo(MentoringRelationship::class, 'relationship_id');
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(MentoringRequest::class, 'request_id');
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(SessionParticipant::class, 'session_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SessionMessage::class, 'session_id');
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(SessionFeedback::class, 'session_id');
    }

    public function resourceLinks(): HasMany
    {
        return $this->hasMany(SessionResource::class, 'peer_mentoring_session_id');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function scopeUpcoming($query)
    {
        return $query->whereIn('status', [
            SessionStatus::Scheduled->value,
            SessionStatus::AwaitingConfirmation->value,
        ])->where('scheduled_start_at', '>=', now()->subHour());
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', SessionStatus::Completed->value);
    }

    public function isParticipant(User $user): bool
    {
        return $this->participants()->where('user_id', $user->id)->exists()
            || $this->mentor_id === $user->id;
    }

    public function participantRole(User $user): ?SessionRole
    {
        if ($this->mentor_id === $user->id) {
            return SessionRole::Mentor;
        }

        $participant = $this->participants()->where('user_id', $user->id)->first();

        return $participant?->role;
    }

    public function isMentor(User $user): bool
    {
        return $this->mentor_id === $user->id;
    }

    public function menteeParticipants()
    {
        return $this->participants()->where('role', SessionRole::Mentee->value)->with('user');
    }

    public function hasFeedbackFrom(User $user): bool
    {
        return $this->feedback()->where('author_id', $user->id)->exists();
    }

    public function counterpartFor(User $user): ?User
    {
        $ids = $this->participants()
            ->pluck('user_id')
            ->merge([$this->mentor_id])
            ->unique();

        $otherId = $ids->first(fn ($id) => (int) $id !== $user->id);

        return $otherId ? User::query()->find($otherId) : null;
    }
}
