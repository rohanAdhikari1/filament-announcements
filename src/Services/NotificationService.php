<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Services;

use Illuminate\Database\Eloquent\Model;
use Rohanadhikari\FilamentAnnouncements\Jobs\SendAnnouncementNotificationJob;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Thin by design, same as TrackingService: it only dispatches queued jobs,
 * one per (announcement, recipient, channel) combination, and never sends
 * anything itself — ChannelManager and the concrete channels own that.
 */
final class NotificationService
{
    /**
     * @param  array<int, string>  $channelKeys
     */
    public function notify(Announcement $announcement, Model $recipient, array $channelKeys): void
    {
        foreach ($channelKeys as $channelKey) {
            SendAnnouncementNotificationJob::dispatch($announcement, $recipient, $channelKey);
        }
    }

    /**
     * @param  iterable<int, Model>  $recipients
     * @param  array<int, string>  $channelKeys
     */
    public function notifyMany(Announcement $announcement, iterable $recipients, array $channelKeys): void
    {
        foreach ($recipients as $recipient) {
            $this->notify($announcement, $recipient, $channelKeys);
        }
    }

    /**
     * Dispatches through whichever channels the announcement itself
     * requests, via meta['channels'] — the same pragmatic meta-JSON
     * pattern used for recurrence and visibility conditions elsewhere in
     * this package.
     */
    public function notifyUsingConfiguredChannels(Announcement $announcement, Model $recipient): void
    {
        $channels = $announcement->meta['channels'] ?? [];

        if (! is_array($channels) || $channels === []) {
            return;
        }

        $this->notify($announcement, $recipient, $channels);
    }
}
