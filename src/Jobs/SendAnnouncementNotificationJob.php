<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Rohanadhikari\FilamentAnnouncements\Managers\ChannelManager;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class SendAnnouncementNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly Announcement $announcement,
        public readonly Model $recipient,
        public readonly string $channelKey,
    ) {}

    public function handle(ChannelManager $channels): void
    {
        $channel = $channels->channel($this->channelKey);

        if (! $channel->shouldSend($this->announcement)) {
            return;
        }

        $channel->send($this->announcement, $this->recipient);
    }
}
