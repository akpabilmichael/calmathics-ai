<?php

namespace App\Models\Peer;

use App\Enums\Peer\ContentStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Answer extends Model
{
    use HasFactory;

    protected $table = 'peer_answers';

    protected $fillable = [
        'peer_question_id',
        'user_id',
        'body',
        'is_accepted',
        'helpful_count',
        'disagree_count',
        'status',
    ];

    protected $casts = [
        'is_accepted' => 'boolean',
        'helpful_count' => 'integer',
        'disagree_count' => 'integer',
        'status' => ContentStatus::class,
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'peer_question_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(AnswerVote::class, 'peer_answer_id');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function scopeVisible($query)
    {
        return $query->where('status', ContentStatus::Visible->value);
    }

    public function isVisible(): bool
    {
        return $this->status === ContentStatus::Visible;
    }
}
