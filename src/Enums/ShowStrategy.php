<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

enum ShowStrategy: string implements HasLabel
{
    case Always = 'always';
    case Once = 'once';
    case PerLogin = 'per_login';
    case PerSession = 'per_session';
    case PerVersion = 'per_version';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Always => 'Always',
            self::Once => 'Show once',
            self::PerLogin => 'Once per login',
            self::PerSession => 'Once per session',
            self::PerVersion => 'Once per version',
        };
    }
}
