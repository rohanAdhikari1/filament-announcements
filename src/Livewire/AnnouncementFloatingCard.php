<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\ResolvesDriverAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;

/**
 * Unlike AnnouncementToast, a floating card is persistent — it never
 * auto-dismisses on a timer, only when the recipient explicitly closes
 * it. This started as a reuse of the Toast component (a forward-reference
 * comment in FloatingCardDriver said as much); it earns its own dedicated
 * component now, the same way AnnouncementSidebar did.
 */
class AnnouncementFloatingCard extends Component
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

    public function render(): View
    {
        [$announcements, $themes] = $this->resolveForDriver(Driver::FloatingCard, limit: 3);

        return view('filament-announcements::livewire.announcement-floating-card', [
            'announcements' => $announcements,
            'themes' => $themes,
        ]);
    }
}
