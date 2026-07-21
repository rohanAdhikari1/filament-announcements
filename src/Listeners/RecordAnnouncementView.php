<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners;

use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementSeen;

final class RecordAnnouncementView
{
    public function __construct(
        private readonly TrackingRepositoryContract $repository,
    ) {}

    public function handle(AnnouncementSeen $event): void
    {
        $this->repository->recordView($event->announcement, $event->recipient, $event->context);
    }
}
