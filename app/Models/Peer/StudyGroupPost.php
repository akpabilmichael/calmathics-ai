<?php

namespace App\Models\Peer;

use App\Enums\Peer\ContentStatus;
use App\Enums\Peer\GroupPostType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class StudyGroupPost extends Model
{
    use HasFactory;

    protected $table = 'peer_study_group_posts';

    protected $fillable = [
        'peer_study_group_id',
        'author_id',
        'body',
        'type',
        'is_pinned',
        'status',
        'report_count',
    ];

    protected $casts = [
        'type' => GroupPostType::class,
        'is_pinned' => 'boolean',
        'status' => ContentStatus::class,
        'report_count' => 'integer',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(StudyGroup::class, 'peer_study_group_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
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
