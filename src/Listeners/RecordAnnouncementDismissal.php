<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners;

use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementDismissed;

final class RecordAnnouncementDismissal
{
    public function __construct(
        private readonly TrackingRepositoryContract $repository,
    ) {}

    public function handle(AnnouncementDismissed $event): void
    {
        $this->repository->recordDismissal(
            $event->announcement,
            $event->recipient,
            $event->context,
            $event->reason,
        );
    }
}
