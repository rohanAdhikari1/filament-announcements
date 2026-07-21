<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Scheduling;

use Rohanadhikari\FilamentAnnouncements\Contracts\SchedulerContract;
use Rohanadhikari\FilamentAnnouncements\Data\SchedulerResult;
use Rohanadhikari\FilamentAnnouncements\Jobs\PublishAnnouncementJob;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class PublishScheduler implements SchedulerContract
{
    public function __construct(
        private readonly int $chunkSize = 200,
    ) {}

    public function run(): SchedulerResult
    {
        $dispatched = [];

        Announcement::query()
            ->dueForPublishing()
            ->select(['id'])
            ->chunkById($this->chunkSize, function ($announcements) use (&$dispatched): void {
                foreach ($announcements as $announcement) {
                    PublishAnnouncementJob::dispatch($announcement->id);
                    $dispatched[] = $announcement->id;
                }
            });

        return new SchedulerResult(dispatched: count($dispatched), announcementIds: $dispatched);
    }
}
