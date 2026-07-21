<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\RendersThemedAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\TracksAnnouncementImpressions;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

class AnnouncementSidebar extends Component
{
    use RendersThemedAnnouncements;
    use TracksAnnouncementImpressions;

    public int $limit = 5;

    public function render(): View
    {
        $announcements = app(VisibleAnnouncementsResolver::class)->resolve(
            recipient: auth()->user(),
            context: $this->context(),
            excludeDismissed: true,
            limit: $this->limit,
        );

        $this->trackSeen($announcements);

        return view('filament-announcements::livewire.announcement-sidebar', [
            'announcements' => $announcements,
            'themes' => $this->renderThemesFor($announcements),
        ]);
    }
}
