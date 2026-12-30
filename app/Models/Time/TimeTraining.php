<?php

namespace App\Models\Time;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class TimeTraining extends Model
{
    use HasFactory;

    protected $table = 'time_trainings';

    protected $fillable = [
        'school_id',
        'title',
        'type',
        'starts_at',
        'ends_at',
        'venue',
        'facilitator',
        'status',
        'teachers_expected',
        'teachers_attended',
        'students_target',
        'public_token',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'teachers_expected' => 'integer',
        'teachers_attended' => 'integer',
        'students_target' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (TimeTraining $training) {
            if (blank($training->public_token)) {
                $training->public_token = Str::random(32);
            }
        });
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(TimeTeacherParticipant::class, 'training_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(TimeTeacherAssessment::class, 'training_id');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function publicUrl(): string
    {
        return route('time.training.landing', $this->public_token);
    }

    /**
     * Teachers who completed both the pre- and post-training questionnaires.
     */
    public function fullyParticipatedCount(): int
    {
        return $this->participants()
            ->whereNotNull('pre_completed_at')
            ->whereNotNull('post_completed_at')
            ->count();
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'pre' => 'Pre-training',
            'post' => 'Post-training',
            'combined' => 'Combined training',
            default => ucfirst((string) $this->type),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'planned' => 'Planned',
            'in_progress' => 'In progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => ucfirst((string) $this->status),
        };
    }
}
