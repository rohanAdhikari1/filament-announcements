<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\ResolvesDriverAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;

class AnnouncementToast extends Component
{
    use ResolvesDriverAnnouncements;

    /**
     * Toasts auto-dismiss client-side after this many milliseconds unless
     * marked sticky — purely a frontend concern, so it lives in the view.
     */
    public int $autoDismissMs = 6000;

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
        [$announcements, $themes] = $this->resolveForDriver(Driver::Toast, limit: 3);

        return view('filament-announcements::livewire.announcement-toast', [
            'announcements' => $announcements,
            'themes' => $themes,
        ]);
    }
}
