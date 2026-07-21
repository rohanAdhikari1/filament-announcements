<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Events;

use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementAction;

final readonly class AnnouncementAccepted
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        public Announcement $announcement,
        public mixed $recipient,
        public ?AnnouncementAction $action = null,
        public array $context = [],
    ) {}
}
