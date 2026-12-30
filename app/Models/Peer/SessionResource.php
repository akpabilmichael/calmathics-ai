<?php

namespace App\Models\Peer;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionResource extends Model
{
    use HasFactory;

    protected $table = 'peer_session_resources';

    protected $fillable = [
        'peer_mentoring_session_id',
        'peer_resource_id',
        'added_by',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(MentoringSession::class, 'peer_mentoring_session_id');
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class, 'peer_resource_id');
    }

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
