<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

enum Theme: string implements HasLabel
{
    case Default = 'default';
    case Minimal = 'minimal';
    case Glass = 'glass';
    case Gradient = 'gradient';
    case Modern = 'modern';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Default => 'Default',
            self::Minimal => 'Minimal',
            self::Glass => 'Glass',
            self::Gradient => 'Gradient',
            self::Modern => 'Modern',
        };
    }
}
