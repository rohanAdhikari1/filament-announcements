<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners;

use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementActionEventType;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementClicked;

final class RecordAnnouncementClick
{
    public function __construct(
        private readonly TrackingRepositoryContract $repository,
    ) {}

    public function handle(AnnouncementClicked $event): void
    {
        $this->repository->recordActionEvent(
            $event->announcement,
            $event->recipient,
            AnnouncementActionEventType::Clicked,
            $event->action,
            $event->context,
        );
    }
}
