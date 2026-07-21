<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Themes;

use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

final class ModernTheme implements ThemeContract
{
    public function key(): string
    {
        return Theme::Modern->value;
    }

    public function label(): string
    {
        return 'Modern';
    }

    public function colors(): array
    {
        return [
            'background' => 'bg-gray-950',
            'border' => 'border border-gray-800',
            'text' => 'text-white',
            'icon' => 'text-primary-400',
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
        return '2xl';
    }

    public function shadow(): string
    {
        return 'xl';
    }
}
