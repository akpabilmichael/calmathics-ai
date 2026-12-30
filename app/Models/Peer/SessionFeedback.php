<?php

namespace App\Models\Peer;

use App\Enums\Peer\SessionRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionFeedback extends Model
{
    use HasFactory;

    protected $table = 'peer_session_feedback';

    protected $fillable = [
        'session_id',
        'author_id',
        'role',
        'rating',
        'helpful',
        'comments',
    ];

    protected $casts = [
        'role' => SessionRole::class,
        'rating' => 'integer',
        'helpful' => 'boolean',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(MentoringSession::class, 'session_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
