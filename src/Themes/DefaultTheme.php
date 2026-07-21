<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Themes;

use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

final class DefaultTheme implements ThemeContract
{
    public function key(): string
    {
        return Theme::Default->value;
    }

    public function label(): string
    {
        return 'Default';
    }

    public function colors(): array
    {
        return [
            'background' => 'bg-white dark:bg-gray-900',
            'border' => 'border border-gray-200 dark:border-gray-700',
            'text' => 'text-gray-900 dark:text-gray-100',
            'icon' => 'text-gray-500 dark:text-gray-400',
            'accent' => 'primary',
        ];
    }

    public function isGlass(): bool
    {
        return false;
    }

    public function isGradient(): bool
    {
        return false;
    }

    public function rounded(): string
    {
        return 'lg';
    }

    public function shadow(): string
    {
        return 'sm';
    }
}
