<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\Concerns\RendersAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;
use Rohanadhikari\FilamentAnnouncements\Filament\Widgets\AnnouncementDashboardCardOnlyWidget;

final class DashboardCardDriver implements DisplayDriverContract
{
    use RendersAnnouncement;

    public function driverEnum(): Driver
    {
        return Driver::DashboardCard;
    }

    public function view(): string
    {
        return 'filament-announcements::drivers.dashboard-card';
    }

    public function component(): ?string
    {
        return AnnouncementDashboardCardOnlyWidget::class;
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
