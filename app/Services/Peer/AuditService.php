<?php

namespace App\Services\Peer;

use App\Models\Peer\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditService
{
    /**
     * Record an administrative or sensitive action. Audit records are only
     * written through this service; there is no update or delete route.
     */
    public function log(
        string $action,
        Model|string|null $auditable = null,
        string $description = '',
        array $before = [],
        array $after = []
    ): AuditLog {
        $type = null;
        $id = null;

        if ($auditable instanceof Model) {
            $type = $auditable->getMorphClass();
            $id = $auditable->getKey();
        } elseif (is_string($auditable)) {
            $type = $auditable;
        }

        return AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => $type,
            'auditable_id' => $id,
            'description' => $description !== '' ? $description : $action,
            'before' => $before === [] ? null : $before,
            'after' => $after === [] ? null : $after,
            'ip_hash' => $this->ipHash(),
        ]);
    }

    protected function ipHash(): ?string
    {
        if (app()->runningInConsole()) {
            return null;
        }

        $ip = request()->ip();

        if (! $ip) {
            return null;
        }

        return hash_hmac('sha256', $ip, (string) config('app.key'));
    }
}
