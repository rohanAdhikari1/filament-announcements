<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\ResolvesDriverAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;

class AnnouncementBanner extends Component
{
    use ResolvesDriverAnnouncements;

    public function dismiss(int $announcementId): void
    {
        $announcement = Announcement::query()->find($announcementId);

        if ($announcement === null) {
            return;
        }

        app(TrackingService::class)->recordDismissed($announcement, auth()->user(), $this->context());
    }

    public function click(int $announcementId, ?int $actionId = null): void
    {
        $announcement = Announcement::query()->find($announcementId);

        if ($announcement === null) {
            return;
        }

        $action = $actionId !== null
            ? $announcement->actions->firstWhere('id', $actionId)
            : null;

        app(TrackingService::class)->recordClicked($announcement, auth()->user(), $action, $this->context());
    }

    public function render(): View
    {
        [$announcements, $themes] = $this->resolveForDriver(Driver::Banner);

        return view('filament-announcements::livewire.announcement-banner', [
            'announcements' => $announcements,
            'themes' => $themes,
        ]);
    }
}
