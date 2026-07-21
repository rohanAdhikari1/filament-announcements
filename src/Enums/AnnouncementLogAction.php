<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AnnouncementLogAction: string implements HasColor, HasLabel
{
    case Created = 'created';
    case Updated = 'updated';
    case Published = 'published';
    case Scheduled = 'scheduled';
    case Expired = 'expired';
    case Archived = 'archived';
    case Deleted = 'deleted';
    case Restored = 'restored';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Created => 'Created',
            self::Updated => 'Updated',
            self::Published => 'Published',
            self::Scheduled => 'Scheduled',
            self::Expired => 'Expired',
            self::Archived => 'Archived',
            self::Deleted => 'Deleted',
            self::Restored => 'Restored',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Created => 'success',
            self::Updated => 'info',
            self::Published => 'success',
            self::Scheduled => 'info',
            self::Expired => 'warning',
            self::Archived => 'gray',
            self::Deleted => 'danger',
            self::Restored => 'warning',
        };
    }
}
