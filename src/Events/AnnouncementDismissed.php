<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Events;

use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final readonly class AnnouncementDismissed
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        public Announcement $announcement,
        public mixed $recipient,
        public array $context = [],
        public ?string $reason = null,
    ) {}
}
