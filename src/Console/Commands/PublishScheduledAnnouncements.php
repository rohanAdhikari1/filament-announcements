<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Console\Commands;

use Illuminate\Console\Command;
use Rohanadhikari\FilamentAnnouncements\Scheduling\PublishScheduler;

final class PublishScheduledAnnouncements extends Command
{
    protected $signature = 'filament-announcements:publish-scheduled';

    protected $description = 'Dispatch jobs to publish announcements that are due.';

    public function handle(PublishScheduler $scheduler): int
    {
        $result = $scheduler->run();

        $this->info("Dispatched {$result->dispatched} announcement(s) for publishing.");

        return self::SUCCESS;
    }
}
