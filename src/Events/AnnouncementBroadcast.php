<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Database\Eloquent\Model;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * A dedicated broadcastable event rather than piggybacking on Laravel's
 * generic notification "broadcast" channel — that updates client-side
 * notification state, whereas this is meant for pushing a live
 * announcement into an already-open session (e.g. surfacing a Critical
 * announcement as a Toast without the recipient refreshing the page).
 * ShouldBroadcastNow (not ShouldBroadcast) since the whole point is
 * immediacy, not queued delivery.
 */
final class AnnouncementBroadcast implements ShouldBroadcastNow
{
    use InteractsWithSockets;

    public function __construct(
        public readonly Announcement $announcement,
        public readonly Model $recipient,
    ) {}

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('filament-announcements.' . $this->recipient->getKey());
    }

    public function broadcastAs(): string
    {
        return 'announcement.pushed';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->announcement->id,
            'uuid' => $this->announcement->uuid,
            'title' => $this->announcement->title,
            'description' => $this->announcement->description,
            'type' => $this->announcement->type->value,
            'priority' => $this->announcement->priority->value,
            'driver' => $this->announcement->driver->value,
        ];
    }
}
