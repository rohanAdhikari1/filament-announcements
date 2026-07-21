<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\RendersThemedAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\TracksAnnouncementImpressions;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

/**
 * Shows exactly one announcement — the single highest-priority, most
 * recently published one currently visible to the recipient. Ordering is
 * inherited entirely from VisibleAnnouncementsResolver (priority_weight
 * desc, then publish_at desc), so "most urgent" and "most recent" are
 * really "most urgent, tie-broken by most recent".
 */
class AnnouncementLatest extends Component
{
    use RendersThemedAnnouncements;
    use TracksAnnouncementImpressions;

    public function dismiss(int $announcementId): void
    {
        $announcement = Announcement::query()->find($announcementId);

        if ($announcement === null) {
            return;
        }

        app(TrackingService::class)->recordDismissed($announcement, auth()->user(), $this->context());
    }

    public function render(): View
    {
        $announcements = app(VisibleAnnouncementsResolver::class)->resolve(
            recipient: auth()->user(),
            context: $this->context(),
            excludeDismissed: true,
            limit: 1,
        );

        $this->trackSeen($announcements);

        return view('filament-announcements::livewire.announcement-latest', [
            'announcement' => $announcements->first(),
            'theme' => $announcements->isNotEmpty() ? $this->renderThemesFor($announcements)[$announcements->first()->id] : null,
        ]);
    }
}
