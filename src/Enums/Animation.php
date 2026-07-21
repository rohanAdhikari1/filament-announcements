<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

enum Animation: string implements HasLabel
{
    case None = 'none';
    case Fade = 'fade';
    case Slide = 'slide';
    case Bounce = 'bounce';
    case Zoom = 'zoom';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::None => 'None',
            self::Fade => 'Fade',
            self::Slide => 'Slide',
            self::Bounce => 'Bounce',
            self::Zoom => 'Zoom',
        };
    }
}
