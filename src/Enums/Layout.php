<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

enum Layout: string implements HasLabel
{
    case Stacked = 'stacked';
    case Inline = 'inline';
    case Split = 'split';
    case Centered = 'centered';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Stacked => 'Stacked',
            self::Inline => 'Inline',
            self::Split => 'Split',
            self::Centered => 'Centered',
        };
    }
}
