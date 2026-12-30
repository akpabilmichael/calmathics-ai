<?php

namespace App\Support\Peer;

use App\Models\Peer\PeerProfile;
use Illuminate\Support\Str;

class PeerIdentity
{
    /**
     * A safe public display name: first name plus the last initial.
     */
    public function displayName(string $fullName): string
    {
        $parts = preg_split('/\s+/', trim($fullName)) ?: [];
        $parts = array_values(array_filter($parts));

        if ($parts === []) {
            return 'Peer learner';
        }

        $first = $parts[0];

        if (count($parts) === 1) {
            return Str::limit($first, 60, '');
        }

        $lastInitial = mb_substr($parts[count($parts) - 1], 0, 1);

        return Str::limit($first.' '.$lastInitial.'.', 60, '');
    }

    /**
     * Suggest a unique, non-reserved public handle.
     */
    public function suggestHandle(string $fullName): string
    {
        $base = Str::slug($fullName);
        $base = trim($base, '-');

        if ($base === '') {
            $base = 'student';
        }

        $base = mb_substr($base, 0, max(3, (int) config('peer.handle_max', 24) - 5));

        if (in_array($base, config('peer.reserved_handles', []), true)) {
            $base = 'peer-'.$base;
        }

        for ($attempt = 0; $attempt < 12; $attempt++) {
            $candidate = $base.'-'.random_int(1000, 9999);

            if (! PeerProfile::withTrashed()->where('handle', $candidate)->exists()) {
                return $candidate;
            }
        }

        return 'student-'.random_int(100000, 999999);
    }
}
