<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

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
