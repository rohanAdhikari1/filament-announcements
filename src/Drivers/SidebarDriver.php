<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\Concerns\RendersAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;
use Rohanadhikari\FilamentAnnouncements\Livewire\AnnouncementSidebar;

final class SidebarDriver implements DisplayDriverContract
{
    use RendersAnnouncement;

    public function driverEnum(): Driver
    {
        return Driver::Sidebar;
    }

    public function view(): string
    {
        return 'filament-announcements::drivers.sidebar';
    }

    public function component(): ?string
    {
        // Its own dedicated component now that one exists — no longer a
        // forward-reference to AnnouncementFeed borrowed as a stand-in.
        return AnnouncementSidebar::class;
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
