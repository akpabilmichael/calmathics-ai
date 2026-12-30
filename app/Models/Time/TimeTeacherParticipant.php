<?php

namespace App\Models\Time;

use App\Models\School;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TimeTeacherParticipant extends Model
{
    use HasFactory;

    protected $table = 'time_teacher_participants';

    protected $fillable = [
        'training_id',
        'school_id',
        'participant_code',
        'sex',
        'experience_band',
        'previous_training',
        'previous_training_details',
        'match_status',
        'label',
        'recovery_ip_hash',
        'pre_completed_at',
        'post_completed_at',
    ];

    protected $casts = [
        'previous_training' => 'boolean',
        'pre_completed_at' => 'datetime',
        'post_completed_at' => 'datetime',
    ];

    public function training(): BelongsTo
    {
        return $this->belongsTo(TimeTraining::class, 'training_id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(TimeTeacherAssessment::class, 'participant_id');
    }

    public function preAssessment(): HasOne
    {
        return $this->hasOne(TimeTeacherAssessment::class, 'participant_id')->where('phase', 'pre');
    }

    public function postAssessment(): HasOne
    {
        return $this->hasOne(TimeTeacherAssessment::class, 'participant_id')->where('phase', 'post');
    }

    public function scopeMatched($query)
    {
        return $query->where('match_status', 'matched');
    }

    public function scopePreOnly($query)
    {
        return $query->where('match_status', 'unmatched_pre');
    }

    public function scopePostOnly($query)
    {
        return $query->where('match_status', 'unmatched_post');
    }

    public function isMatched(): bool
    {
        return $this->match_status === 'matched';
    }

    public function matchLabel(): string
    {
        return match ($this->match_status) {
            'matched' => 'Matched',
            'unmatched_pre' => 'Pre only',
            'unmatched_post' => 'Post only',
            default => ucfirst((string) $this->match_status),
        };
    }

    public function getRouteKeyName(): string
    {
        return 'participant_code';
    }
}
