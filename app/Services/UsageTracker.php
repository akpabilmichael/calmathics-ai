<?php

namespace App\Services;

use App\Models\UsageLog;
use Illuminate\Support\Facades\Auth;

class UsageTracker
{
    public static function log(string $feature, string $action = null, array $metadata = []): void
    {
        if (!Auth::check()) {
            return;
        }

        UsageLog::create([
            'user_id' => Auth::id(),
            'feature' => $feature,
            'action' => $action,
            'route' => request()->path(),
            'metadata' => $metadata,
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);

        Auth::user()->update(['last_activity_at' => now()]);
    }
}
