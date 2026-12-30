<?php

namespace App\Models\Peer;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    use HasFactory;

    protected $table = 'peer_audit_logs';

    protected $fillable = [
        'actor_id',
        'action',
        'auditable_type',
        'auditable_id',
        'description',
        'before',
        'after',
        'ip_hash',
    ];

    protected $casts = [
        'before' => 'array',
        'after' => 'array',
    ];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
