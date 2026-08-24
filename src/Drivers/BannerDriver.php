<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\Concerns\RendersAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

final class BannerDriver implements DisplayDriverContract
{
    use RendersAnnouncement;

    public function driverEnum(): Driver
    {
        return Driver::Banner;
    }

    public function view(): string
    {
        return 'filament-announcements::drivers.banner';
    }

    public function component(): ?string
    {
        // A Livewire 4 multi-file component tag name, not a PHP
        // class-string — resources/views/livewire/announcement-positioned/
        // has no autoloadable class (see
        // FilamentAnnouncementsServiceProvider::registerLivewireComponents()).
        return 'filament-announcements::announcement-positioned';
    }

    public function supportsMultiple(): bool
    {
        return true;
    }

    public function defaultTheme(): Theme
    {
        return Theme::Default;
    }
}
