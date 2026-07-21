<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

final readonly class SchedulerResult
{
    /**
     * @param  array<int, int>  $announcementIds
     */
    public function __construct(
        public int $dispatched,
        public array $announcementIds = [],
    ) {}
}
