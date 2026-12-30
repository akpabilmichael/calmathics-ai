<?php

namespace App\Console\Commands;

use App\Services\Peer\MentoringSessionService;
use Illuminate\Console\Command;

class AutoCompletePeerSessions extends Command
{
    protected $signature = 'peer:auto-complete-sessions';

    protected $description = 'Complete Peer Learning sessions confirmed by a mentor but not confirmed by a mentee within 72 hours';

    public function handle(MentoringSessionService $sessions): int
    {
        $count = $sessions->autoCompleteStale();

        $this->info($count.' session(s) auto-completed.');

        return self::SUCCESS;
    }
}
