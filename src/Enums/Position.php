<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

enum Position: string implements HasLabel
{
    case TopLeft = 'top_left';
    case TopCenter = 'top_center';
    case TopRight = 'top_right';
    case BottomLeft = 'bottom_left';
    case BottomCenter = 'bottom_center';
    case BottomRight = 'bottom_right';
    case Center = 'center';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::TopLeft => 'Top Left',
            self::TopCenter => 'Top Center',
            self::TopRight => 'Top Right',
            self::BottomLeft => 'Bottom Left',
            self::BottomCenter => 'Bottom Center',
            self::BottomRight => 'Bottom Right',
            self::Center => 'Center',
        };
    }
}
