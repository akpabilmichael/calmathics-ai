<?php

namespace App\Models\Peer;

use App\Enums\Peer\GoalStatus;
use App\Enums\Peer\GoalTargetType;
use App\Models\CurriculumSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningGoal extends Model
{
    use HasFactory;

    protected $table = 'peer_learning_goals';

    protected $fillable = [
        'user_id',
        'curriculum_subject_id',
        'title',
        'description',
        'target_type',
        'target_value',
        'current_value',
        'status',
        'due_date',
    ];

    protected $casts = [
        'target_type' => GoalTargetType::class,
        'target_value' => 'integer',
        'current_value' => 'integer',
        'status' => GoalStatus::class,
        'due_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', GoalStatus::Active->value);
    }

    public function progressPercent(): int
    {
        if ($this->target_value <= 0) {
            return 0;
        }

        return min(100, (int) round(($this->current_value / $this->target_value) * 100));
    }
}
