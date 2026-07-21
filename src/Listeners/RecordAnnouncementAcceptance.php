<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners;

use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementActionEventType;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementAccepted;

final class RecordAnnouncementAcceptance
{
    public function __construct(
        private readonly TrackingRepositoryContract $repository,
    ) {}

    public function handle(AnnouncementAccepted $event): void
    {
        $this->repository->recordActionEvent(
            $event->announcement,
            $event->recipient,
            AnnouncementActionEventType::Accepted,
            $event->action,
            $event->context,
        );
    }
}
