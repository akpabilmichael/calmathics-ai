<?php

namespace App\Models\Peer;

use App\Enums\Peer\DiscussionType;
use App\Enums\Peer\QuestionStatus;
use App\Models\CurriculumContent;
use App\Models\CurriculumSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'peer_questions';

    protected $attributes = [
        'type' => 'question',
    ];

    protected $fillable = [
        'user_id',
        'curriculum_subject_id',
        'curriculum_content_id',
        'title',
        'type',
        'image_path',
        'body',
        'status',
        'views_count',
        'answers_count',
        'is_flagged',
    ];

    protected $casts = [
        'type' => DiscussionType::class,
        'status' => QuestionStatus::class,
        'views_count' => 'integer',
        'answers_count' => 'integer',
        'is_flagged' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(CurriculumSubject::class, 'curriculum_subject_id');
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(CurriculumContent::class, 'curriculum_content_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'peer_question_id');
    }

    public function acceptedAnswer()
    {
        return $this->hasOne(Answer::class, 'peer_question_id')->where('is_accepted', true);
    }

    public function scopeVisible($query)
    {
        return $query->where('status', '!=', QuestionStatus::Hidden->value);
    }

    public function isVisible(): bool
    {
        return $this->status !== QuestionStatus::Hidden;
    }

    public function isOwner(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    public function isQuestion(): bool
    {
        return $this->type === DiscussionType::Question;
    }

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return route('peer.questions.image', $this);
    }
}
