<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Themes;

use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

final class GlassTheme implements ThemeContract
{
    public function key(): string
    {
        return Theme::Glass->value;
    }

    public function label(): string
    {
        return 'Glass';
    }

    public function colors(): array
    {
        return [
            'background' => 'bg-white/60 dark:bg-gray-900/50',
            'border' => 'border border-white/30 dark:border-white/10',
            'text' => 'text-gray-900 dark:text-gray-100',
            'icon' => 'text-gray-600 dark:text-gray-300',
            'accent' => 'primary',
        ];
    }

    public function isGlass(): bool
    {
        return true;
    }

    public function isGradient(): bool
    {
        return false;
    }

    public function rounded(): string
    {
        return 'xl';
    }

    public function shadow(): string
    {
        return 'lg';
    }
}
