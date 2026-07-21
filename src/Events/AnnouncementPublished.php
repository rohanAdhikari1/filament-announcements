<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Events;

use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final readonly class AnnouncementPublished
{
    public function __construct(
        public Announcement $announcement,
        public mixed $actor = null,
    ) {}
}
