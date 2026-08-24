<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Widgets;

use Filament\Widgets\Widget;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\RendersThemedAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\TracksAnnouncementImpressions;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

/**
 * The DashboardCard driver's own widget — unlike AnnouncementDashboardCardWidget
 * (an unfiltered digest of the top 3 visible announcements regardless of
 * driver, always registered on every panel), this one only surfaces
 * announcements whose author explicitly picked the "Dashboard Card"
 * driver, matching the semantics every other driver has (an announcement
 * only appears on the surface it was assigned to).
 */
class AnnouncementDashboardCardOnlyWidget extends Widget
{
    use RendersThemedAnnouncements;
    use TracksAnnouncementImpressions;

    protected string $view = 'filament-announcements::filament.widgets.announcement-dashboard-card-only';

    protected int|string|array $columnSpan = 2;

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $announcements = app(VisibleAnnouncementsResolver::class)->resolve(
            recipient: auth()->user(),
            context: $this->context(),
            driver: Driver::DashboardCard,
            excludeDismissed: true,
            limit: 5,
        );

        $this->trackSeen($announcements);

        return [
            'announcements' => $announcements,
            'themes' => $this->renderThemesFor($announcements),
        ];
    }
}
