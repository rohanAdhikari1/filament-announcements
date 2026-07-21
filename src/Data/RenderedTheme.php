<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

/**
 * The presentation-ready result of rendering a ThemeContract (plus any
 * per-announcement color override). A future Blade view consumes this
 * directly instead of reaching back into the theme/announcement itself.
 */
final readonly class RenderedTheme
{
    public function __construct(
        public string $key,
        public string $containerClasses,
        public string $textClasses,
        public string $iconClasses,
        public string $accentColor,
        public bool $isGlass,
        public bool $isGradient,
    ) {}
}
