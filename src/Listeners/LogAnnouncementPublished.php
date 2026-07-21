<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners;

use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementLogAction;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementPublished;
use Rohanadhikari\FilamentAnnouncements\Listeners\Concerns\ExtractsActorId;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementLog;

final class LogAnnouncementPublished
{
    use ExtractsActorId;

    public function handle(AnnouncementPublished $event): void
    {
        AnnouncementLog::create([
            'announcement_id' => $event->announcement->id,
            'user_id' => $this->actorId($event->actor),
            'action' => AnnouncementLogAction::Published,
        ]);
    }
}
