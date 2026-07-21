<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class PublishAnnouncementJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly int $announcementId,
    ) {}

    public function handle(): void
    {
        $announcement = Announcement::query()->find($this->announcementId);

        if ($announcement === null) {
            return;
        }

        // Guard against a race between when this job was dispatched and
        // when it actually runs — someone may have already published or
        // archived it manually in the meantime.
        if ($announcement->status !== Status::Scheduled) {
            return;
        }

        if ($announcement->publish_at !== null && $announcement->publish_at->isFuture()) {
            return;
        }

        $announcement->status = Status::Published;
        $announcement->save();
    }
}
