<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\Concerns\RendersAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;
use Rohanadhikari\FilamentAnnouncements\Livewire\AnnouncementToast;

final class ToastDriver implements DisplayDriverContract
{
    use RendersAnnouncement;

    public function driverEnum(): Driver
    {
        return Driver::Toast;
    }

    public function view(): string
    {
        return 'filament-announcements::drivers.toast';
    }

    public function component(): ?string
    {
        return AnnouncementToast::class;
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
