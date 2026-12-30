<?php

namespace App\Models\Peer;

use App\Enums\Peer\SubjectPriority;
use App\Models\CurriculumSubject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LearningNeed extends Model
{
    use HasFactory;

    protected $table = 'peer_learning_needs';

    protected $fillable = [
        'peer_profile_id',
        'curriculum_subject_id',
        'topic',
        'priority',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'priority' => SubjectPriority::class,
        'is_active' => 'boolean',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(PeerProfile::class, 'peer_profile_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }
}
