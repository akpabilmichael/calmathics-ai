<?php

namespace App\Models\Peer;

use App\Enums\Peer\ContentStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    use HasFactory;

    protected $table = 'peer_comments';

    protected $fillable = [
        'user_id',
        'commentable_type',
        'commentable_id',
        'body',
        'status',
        'report_count',
    ];

    protected $casts = [
        'status' => ContentStatus::class,
        'report_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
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
