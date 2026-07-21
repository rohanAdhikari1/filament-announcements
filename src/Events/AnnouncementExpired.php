<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Events;

use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Almost always system-triggered (via ExpireAnnouncementJob from the
 * scheduling phase, when a due announcement is not recurring), so actor
 * is typically null — kept for the rare case of a manual status change.
 */
final readonly class AnnouncementExpired
{
    public function __construct(
        public Announcement $announcement,
        public mixed $actor = null,
    ) {}
}
