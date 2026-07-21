<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\Concerns\RendersAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;
use Rohanadhikari\FilamentAnnouncements\Filament\Widgets\AnnouncementDashboardCardWidget;

final class WidgetDriver implements DisplayDriverContract
{
    use RendersAnnouncement;

    public function driverEnum(): Driver
    {
        return Driver::Widget;
    }

    public function view(): string
    {
        return 'filament-announcements::drivers.widget';
    }

    public function component(): ?string
    {
        // Rendered through Filament's own Widget system rather than a bare
        // Livewire component.
        return AnnouncementDashboardCardWidget::class;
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
