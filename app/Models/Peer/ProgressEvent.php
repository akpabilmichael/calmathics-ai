<?php

namespace App\Models\Peer;

use App\Enums\Peer\ProgressEventType;
use App\Models\CurriculumSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ProgressEvent extends Model
{
    use HasFactory;

    protected $table = 'peer_progress_events';

    protected $fillable = [
        'user_id',
        'type',
        'curriculum_subject_id',
        'source_type',
        'source_id',
        'points',
        'metadata',
        'occurred_at',
    ];

    protected $casts = [
        'type' => ProgressEventType::class,
        'points' => 'integer',
        'metadata' => 'array',
        'occurred_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function source(): MorphTo
    {
        return $this->morphTo();
    }
}
