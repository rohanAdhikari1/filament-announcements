<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\RendersThemedAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\TracksAnnouncementImpressions;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

class AnnouncementFeed extends Component
{
    use RendersThemedAnnouncements;
    use TracksAnnouncementImpressions;

    public ?string $typeFilter = null;

    public ?string $priorityFilter = null;

    public int $displayCount = 10;

    public function loadMore(): void
    {
        $this->displayCount += 10;
    }

    public function dismiss(int $announcementId): void
    {
        $announcement = Announcement::query()->find($announcementId);

        if ($announcement === null) {
            return;
        }

        app(TrackingService::class)->recordDismissed($announcement, auth()->user(), $this->context());
    }

    public function markRead(int $announcementId): void
    {
        $announcement = Announcement::query()->find($announcementId);

        if ($announcement === null) {
            return;
        }

        app(TrackingService::class)->recordRead($announcement, auth()->user(), $this->context());
    }

    public function render(): View
    {
        $announcements = $this->resolveAnnouncements();

        $this->trackSeen($announcements);

        return view('filament-announcements::livewire.announcement-feed', [
            'announcements' => $announcements,
            'themes' => $this->renderThemesFor($announcements),
            'hasMore' => $announcements->count() >= $this->displayCount,
        ]);
    }

    /**
     * @return Collection<int, Announcement>
     */
    protected function resolveAnnouncements(): Collection
    {
        $announcements = app(VisibleAnnouncementsResolver::class)->resolve(
            recipient: auth()->user(),
            context: $this->context(),
            excludeDismissed: true,
            limit: $this->displayCount,
        );

        if ($this->typeFilter !== null) {
            $announcements = $announcements->filter(
                fn (Announcement $announcement): bool => $announcement->type->value === $this->typeFilter,
            );
        }

        if ($this->priorityFilter !== null) {
            $announcements = $announcements->filter(
                fn (Announcement $announcement): bool => $announcement->priority->value === $this->priorityFilter,
            );
        }

        return $announcements->values();
    }
}
