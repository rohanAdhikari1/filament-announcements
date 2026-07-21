<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners;

use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementRead;

final class RecordAnnouncementRead
{
    public function __construct(
        private readonly TrackingRepositoryContract $repository,
    ) {}

    public function handle(AnnouncementRead $event): void
    {
        $this->repository->recordRead(
            $event->announcement,
            $event->recipient,
            $event->context,
            $event->readingTimeMs,
        );
    }
}
