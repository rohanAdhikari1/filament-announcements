<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Data\SchedulerResult;

/**
 * Implemented by PublishScheduler and ExpireScheduler — each finds the
 * announcements due for its one job and dispatches a queued job per
 * announcement rather than mutating rows inline, so a large batch never
 * blocks the command (or the cron tick) that triggered it.
 */
interface SchedulerContract
{
    public function run(): SchedulerResult;
}
