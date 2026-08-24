<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final readonly class RenderedAnnouncement
{
    public function __construct(
        public Announcement $announcement,
        public RenderedTheme $theme,
        public DisplayDriverContract $driver,
    ) {}
}
