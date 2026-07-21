<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Widgets;

use Filament\Widgets\Widget;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\RendersThemedAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\TracksAnnouncementImpressions;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

/**
 * The Livewire component the Widget driver (from the display driver
 * architecture phase) forward-referenced before this component existed.
 */
class AnnouncementDashboardCardWidget extends Widget
{
    use RendersThemedAnnouncements;
    use TracksAnnouncementImpressions;

    protected string $view = 'filament-announcements::filament.widgets.announcement-dashboard-card';

    protected int|string|array $columnSpan = 2;

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $announcements = app(VisibleAnnouncementsResolver::class)->resolve(
            recipient: auth()->user(),
            context: $this->context(),
            excludeDismissed: true,
            limit: 3,
        );

        $this->trackSeen($announcements);

        return [
            'announcements' => $announcements,
            'themes' => $this->renderThemesFor($announcements),
        ];
    }
}
