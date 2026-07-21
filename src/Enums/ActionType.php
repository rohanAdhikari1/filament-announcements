<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum ActionType: string implements HasIcon, HasLabel
{
    case VisitUrl = 'visit_url';
    case Dismiss = 'dismiss';
    case Accept = 'accept';
    case Reject = 'reject';
    case Download = 'download';
    case LivewireAction = 'livewire_action';
    case FilamentAction = 'filament_action';
    case Custom = 'custom';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::VisitUrl => 'Visit URL',
            self::Dismiss => 'Dismiss',
            self::Accept => 'Accept',
            self::Reject => 'Reject',
            self::Download => 'Download',
            self::LivewireAction => 'Run Livewire Action',
            self::FilamentAction => 'Run Filament Action',
            self::Custom => 'Custom Action',
        };
    }

    public function getIcon(): string|BackedEnum|Htmlable|null
    {
        return match ($this) {
            self::VisitUrl => 'heroicon-o-arrow-top-right-on-square',
            self::Dismiss => 'heroicon-o-x-mark',
            self::Accept => 'heroicon-o-check',
            self::Reject => 'heroicon-o-x-circle',
            self::Download => 'heroicon-o-arrow-down-tray',
            self::LivewireAction => 'heroicon-o-bolt',
            self::FilamentAction => 'heroicon-o-cursor-arrow-rays',
            self::Custom => 'heroicon-o-puzzle-piece',
        };
    }

    /**
     * Whether this action type requires a "handler" reference (a
     * class@method or action-class string) to be resolvable.
     */
    public function requiresHandler(): bool
    {
        return match ($this) {
            self::LivewireAction, self::FilamentAction, self::Custom => true,
            default => false,
        };
    }
}
