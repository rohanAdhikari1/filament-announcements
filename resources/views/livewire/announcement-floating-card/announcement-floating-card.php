<?php

declare(strict_types=1);

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\ResolvesDriverAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;

/**
 * Unlike AnnouncementToast, a floating card is persistent — it never
 * auto-dismisses on a timer, only when the recipient explicitly closes
 * it.
 */
new class extends Component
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

        return view('filament-announcements::livewire.announcement-floating-card.announcement-floating-card', [
            'announcements' => $announcements,
            'themes' => $themes,
        ]);
    }
};
