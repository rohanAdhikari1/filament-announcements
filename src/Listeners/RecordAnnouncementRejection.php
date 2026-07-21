<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners;

use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementActionEventType;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementRejected;

final class RecordAnnouncementRejection
{
    public function __construct(
        private readonly TrackingRepositoryContract $repository,
    ) {}

    public function handle(AnnouncementRejected $event): void
    {
        $this->repository->recordActionEvent(
            $event->announcement,
            $event->recipient,
            AnnouncementActionEventType::Rejected,
            $event->action,
            $event->context,
        );
    }
}
