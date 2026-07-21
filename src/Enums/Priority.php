<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum Priority: string implements HasColor, HasIcon, HasLabel
{
    case Critical = 'critical';
    case High = 'high';
    case Medium = 'medium';
    case Low = 'low';
    case Info = 'info';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Critical => 'Critical',
            self::High => 'High',
            self::Medium => 'Medium',
            self::Low => 'Low',
            self::Info => 'Info',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Critical => 'danger',
            self::High => 'warning',
            self::Medium => 'info',
            self::Low => 'gray',
            self::Info => 'gray',
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::Critical => 'heroicon-o-fire',
            self::High => 'heroicon-o-exclamation-circle',
            self::Medium => 'heroicon-o-information-circle',
            self::Low => 'heroicon-o-arrow-down-circle',
            self::Info => 'heroicon-o-chat-bubble-left-ellipsis',
        };
    }

    /**
     * Denormalized numeric weight persisted to announcements.priority_weight
     * so the render pipeline can ORDER BY it directly instead of needing a
     * CASE expression on every query.
     */
    public function weight(): int
    {
        return match ($this) {
            self::Critical => 50,
            self::High => 40,
            self::Medium => 30,
            self::Low => 20,
            self::Info => 10,
        };
    }
}
