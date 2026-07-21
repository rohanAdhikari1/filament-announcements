<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Themes;

use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

final class GradientTheme implements ThemeContract
{
    public function key(): string
    {
        return Theme::Gradient->value;
    }

    public function label(): string
    {
        return 'Gradient';
    }

    public function colors(): array
    {
        return [
            'background' => 'bg-gradient-to-r from-primary-500 to-primary-700',
            'border' => 'border-0',
            'text' => 'text-white',
            'icon' => 'text-white',
            'accent' => 'white',
        ];
    }

    public function isGlass(): bool
    {
        return false;
    }

    public function isGradient(): bool
    {
        return true;
    }

    public function rounded(): string
    {
        return 'lg';
    }

    public function shadow(): string
    {
        return 'md';
    }
}
