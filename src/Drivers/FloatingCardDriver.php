<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\Concerns\RendersAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

final class FloatingCardDriver implements DisplayDriverContract
{
    use RendersAnnouncement;

    public function driverEnum(): Driver
    {
        return Driver::FloatingCard;
    }

    public function view(): string
    {
        return 'filament-announcements::drivers.floating-card';
    }

    public function component(): ?string
    {
        // A Livewire 4 multi-file component tag name — see BannerDriver.
        // Persistent rather than auto-dismissing, unlike the Toast driver.
        return 'filament-announcements::announcement-floating-card';
    }

    public function supportsMultiple(): bool
    {
        return true;
    }

    public function defaultTheme(): Theme
    {
        return Theme::Glass;
    }
}
