<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Notifications\Channels;

use Illuminate\Database\Eloquent\Model;
use Rohanadhikari\FilamentAnnouncements\Contracts\NotificationChannelContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Channel;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementBroadcast;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class BroadcastChannel implements NotificationChannelContract
{
    public function key(): string
    {
        return Channel::Broadcast->value;
    }

    public function shouldSend(Announcement $announcement): bool
    {
        return true;
    }

    public function send(Announcement $announcement, Model $recipient): void
    {
        event(new AnnouncementBroadcast($announcement, $recipient));
    }
}
