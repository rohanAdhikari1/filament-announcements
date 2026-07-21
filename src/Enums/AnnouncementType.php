<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum AnnouncementType: string implements HasColor, HasIcon, HasLabel
{
    case Announcement = 'announcement';
    case Notice = 'notice';
    case Alert = 'alert';
    case Maintenance = 'maintenance';
    case Security = 'security';
    case Changelog = 'changelog';
    case Promotion = 'promotion';
    case Warning = 'warning';
    case ReleaseNotes = 'release_notes';
    case Custom = 'custom';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Announcement => 'Announcement',
            self::Notice => 'Notice',
            self::Alert => 'Alert',
            self::Maintenance => 'Maintenance',
            self::Security => 'Security',
            self::Changelog => 'Changelog',
            self::Promotion => 'Promotion',
            self::Warning => 'Warning',
            self::ReleaseNotes => 'Release Notes',
            self::Custom => 'Custom',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Announcement => 'primary',
            self::Notice => 'info',
            self::Alert => 'danger',
            self::Maintenance => 'warning',
            self::Security => 'danger',
            self::Changelog => 'gray',
            self::Promotion => 'success',
            self::Warning => 'warning',
            self::ReleaseNotes => 'info',
            self::Custom => 'gray',
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::Announcement => 'heroicon-o-megaphone',
            self::Notice => 'heroicon-o-information-circle',
            self::Alert => 'heroicon-o-bell-alert',
            self::Maintenance => 'heroicon-o-wrench-screwdriver',
            self::Security => 'heroicon-o-shield-exclamation',
            self::Changelog => 'heroicon-o-document-text',
            self::Promotion => 'heroicon-o-gift',
            self::Warning => 'heroicon-o-exclamation-triangle',
            self::ReleaseNotes => 'heroicon-o-rocket-launch',
            self::Custom => 'heroicon-o-puzzle-piece',
        };
    }
}
