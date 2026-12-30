<?php

namespace App\Models\Peer;

use App\Enums\Peer\SessionRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionParticipant extends Model
{
    use HasFactory;

    protected $table = 'peer_session_participants';

    protected $fillable = [
        'session_id',
        'user_id',
        'role',
        'attended',
        'joined_at',
    ];

    protected $casts = [
        'role' => SessionRole::class,
        'attended' => 'boolean',
        'joined_at' => 'datetime',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(MentoringSession::class, 'session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
