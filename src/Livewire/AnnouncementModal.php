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
 * Resolves exactly one announcement — the ModalDriver from the display
 * driver architecture phase deliberately declares supportsMultiple(): 
 * false, since a modal blocks interaction and stacking a second one on
 * top of the first would be a poor experience.
 */
class AnnouncementModal extends Component
{
    use ResolvesDriverAnnouncements;

    public bool $open = true;

    public function dismiss(int $announcementId): void
    {
        $announcement = Announcement::query()->find($announcementId);

        if ($announcement === null) {
            return;
        }

        $this->open = false;

        app(TrackingService::class)->recordDismissed($announcement, auth()->user(), $this->context());
    }

    public function accept(int $announcementId, ?int $actionId = null): void
    {
        $this->respond($announcementId, $actionId, accepted: true);
    }

    public function reject(int $announcementId, ?int $actionId = null): void
    {
        $this->respond($announcementId, $actionId, accepted: false);
    }

    private function respond(int $announcementId, ?int $actionId, bool $accepted): void
    {
        $announcement = Announcement::query()->find($announcementId);

        if ($announcement === null) {
            return;
        }

        $action = $actionId !== null
            ? $announcement->actions->firstWhere('id', $actionId)
            : null;

        $this->open = false;

        $tracking = app(TrackingService::class);

        if ($accepted) {
            $tracking->recordAccepted($announcement, auth()->user(), $action, $this->context());
        } else {
            $tracking->recordRejected($announcement, auth()->user(), $action, $this->context());
        }
    }

    public function render(): View
    {
        [$announcements, $themes] = $this->resolveForDriver(Driver::Modal, limit: 1);

        return view('filament-announcements::livewire.announcement-modal', [
            'announcement' => $announcements->first(),
            'theme' => $announcements->isNotEmpty() ? $themes[$announcements->first()->id] : null,
        ]);
    }
}
