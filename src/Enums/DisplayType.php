<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * The broader rendering behavior a Driver belongs to — used to decide
 * shared concerns like stacking, z-index/backdrop, and dismissal semantics
 * without every driver having to declare them individually.
 */
enum DisplayType: string implements HasLabel
{
    case Inline = 'inline';
    case Overlay = 'overlay';
    case Indicator = 'indicator';
    case List = 'list';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Inline => 'Inline',
            self::Overlay => 'Overlay',
            self::Indicator => 'Indicator',
            self::List => 'List',
        };
    }
}
