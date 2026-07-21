<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\Concerns\RendersAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;
use Rohanadhikari\FilamentAnnouncements\Livewire\AnnouncementFloatingCard;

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
        // Its own dedicated component now that one exists — persistent
        // rather than auto-dismissing, unlike AnnouncementToast.
        return AnnouncementFloatingCard::class;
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
