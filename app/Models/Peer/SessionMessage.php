<?php

namespace App\Models\Peer;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionMessage extends Model
{
    use HasFactory;

    protected $table = 'peer_session_messages';

    protected $fillable = [
        'session_id',
        'sender_id',
        'body',
        'type',
        'moderated_status',
        'hidden_by',
        'hidden_at',
        'report_count',
    ];

    protected $casts = [
        'hidden_at' => 'datetime',
        'report_count' => 'integer',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(MentoringSession::class, 'session_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function hider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hidden_by');
    }

    public function scopeVisible($query)
    {
        return $query->where('moderated_status', 'visible');
    }

    public function isVisible(): bool
    {
        return $this->moderated_status === 'visible';
    }
}
