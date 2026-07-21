<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Notifications\Channels;

use Illuminate\Database\Eloquent\Model;
use Rohanadhikari\FilamentAnnouncements\Contracts\NotificationChannelContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Channel;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Notifications\AnnouncementNotification;

final class MailChannel implements NotificationChannelContract
{
    public function key(): string
    {
        return Channel::Mail->value;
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

        // Recipients without a routable email address (e.g. no `email`
        // attribute at all) are silently skipped rather than letting
        // Laravel's mailer throw further down the stack.
        if (! isset($recipient->email) || $recipient->email === null) {
            return;
        }

        $recipient->notify(new AnnouncementNotification($announcement, ['mail']));
    }
}
