<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners;

use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementLogAction;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementExpired;
use Rohanadhikari\FilamentAnnouncements\Listeners\Concerns\ExtractsActorId;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementLog;

final class LogAnnouncementExpired
{
    use ExtractsActorId;

    public function handle(AnnouncementExpired $event): void
    {
        AnnouncementLog::create([
            'announcement_id' => $event->announcement->id,
            'user_id' => $this->actorId($event->actor),
            'action' => AnnouncementLogAction::Expired,
        ]);
    }
}
