<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum Channel: string implements HasIcon, HasLabel
{
    case Broadcast = 'broadcast';
    case Mail = 'mail';
    case Slack = 'slack';
    case DatabaseNotification = 'database_notification';
    case Webhook = 'webhook';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Broadcast => 'Broadcast',
            self::Mail => 'Mail',
            self::Slack => 'Slack',
            self::DatabaseNotification => 'Database Notification',
            self::Webhook => 'Webhook',
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::Broadcast => 'heroicon-o-bolt',
            self::Mail => 'heroicon-o-envelope',
            self::Slack => 'heroicon-o-chat-bubble-left-right',
            self::DatabaseNotification => 'heroicon-o-bell',
            self::Webhook => 'heroicon-o-link',
        };
    }
}
