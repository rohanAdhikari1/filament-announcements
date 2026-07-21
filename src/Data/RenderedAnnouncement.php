<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * What the render pipeline actually produces per announcement — enough
 * for a Blade component to render without reaching back into any
 * manager/resolver itself.
 */
final readonly class RenderedAnnouncement
{
    public function __construct(
        public Announcement $announcement,
        public RenderedTheme $theme,
        public DisplayDriverContract $driver,
    ) {}
}
