<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\Concerns\RendersAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

final class NotificationBellDriver implements DisplayDriverContract
{
    use RendersAnnouncement;

    public function driverEnum(): Driver
    {
        return Driver::NotificationBell;
    }

    public function view(): string
    {
        return 'filament-announcements::drivers.notification-bell';
    }

    public function component(): ?string
    {
        // A Livewire 4 multi-file component tag name — see BannerDriver.
        return 'filament-announcements::announcement-notification-bell';
    }

    public function supportsMultiple(): bool
    {
        return true;
    }

    public function defaultTheme(): Theme
    {
        return Theme::Minimal;
    }
}
