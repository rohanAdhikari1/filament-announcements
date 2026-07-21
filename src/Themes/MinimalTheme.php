<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Themes;

use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

final class MinimalTheme implements ThemeContract
{
    public function key(): string
    {
        return Theme::Minimal->value;
    }

    public function label(): string
    {
        return 'Minimal';
    }

    public function colors(): array
    {
        return [
            'background' => 'bg-transparent',
            'border' => 'border-b border-gray-200 dark:border-gray-800',
            'text' => 'text-gray-700 dark:text-gray-300',
            'icon' => 'text-gray-400 dark:text-gray-500',
            'accent' => 'gray',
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
        return 'none';
    }

    public function shadow(): string
    {
        return 'none';
    }
}
