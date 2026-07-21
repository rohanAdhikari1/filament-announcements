<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Console\Commands;

use Illuminate\Console\Command;
use Rohanadhikari\FilamentAnnouncements\Scheduling\ExpireScheduler;

final class ExpireAnnouncements extends Command
{
    protected $signature = 'filament-announcements:expire-due';

    protected $description = 'Dispatch jobs to expire announcements that are due (or reschedule the recurring ones).';

    public function handle(ExpireScheduler $scheduler): int
    {
        $result = $scheduler->run();

        $this->info("Dispatched {$result->dispatched} announcement(s) for expiry/rescheduling.");

        return self::SUCCESS;
    }
}
