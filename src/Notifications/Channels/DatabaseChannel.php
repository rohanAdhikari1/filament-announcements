<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Notifications\Channels;

use Illuminate\Database\Eloquent\Model;
use Rohanadhikari\FilamentAnnouncements\Contracts\NotificationChannelContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Channel;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Notifications\AnnouncementNotification;

/**
 * Duck-types against Laravel's own Notifiable convention (a notify()
 * method) rather than requiring the recipient model to implement any
 * contract of ours.
 */
final class DatabaseChannel implements NotificationChannelContract
{
    public function key(): string
    {
        return Channel::DatabaseNotification->value;
    }

    public function shouldSend(Announcement $announcement): bool
    {
        return true;
    }

    public function send(Announcement $announcement, Model $recipient): void
    {
        if (! method_exists($recipient, 'notify')) {
            return;
        }

        $recipient->notify(new AnnouncementNotification($announcement, ['database']));
    }
}
