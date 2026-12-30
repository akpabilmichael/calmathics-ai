<?php

namespace App\Console\Commands;

use App\Services\Peer\MentoringRequestService;
use Illuminate\Console\Command;

class ExpirePeerRequests extends Command
{
    protected $signature = 'peer:expire-requests';

    protected $description = 'Expire stale Peer Learning mentoring requests';

    public function handle(MentoringRequestService $requests): int
    {
        $count = $requests->expireOld();

        $this->info($count.' mentoring request(s) expired.');

        return self::SUCCESS;
    }
}
