<?php

declare(strict_types=1);

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\ResolvesDriverAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;

/**
 * The single component behind every "ambient content" zone (top of page,
 * top of content, content footer, page footer, navbar header, navbar
 * footer) — one instance is mounted per registered RenderPosition key by
 * AnnouncementsPlugin::boot(), each querying only the Banner-driver
 * announcements assigned to (or defaulting to) that position. `layout`
 * (Stacked vs Inline) — not a separate driver — decides whether an
 * individual announcement renders as a full-width strip or a compact
 * pill, so the same component works for a wide top-of-content banner and
 * a small navbar-header chip alike.
 */
new class extends Component
{
    use ResolvesDriverAnnouncements;

    public string $position;

    public function mount(string $position): void
    {
        $this->position = $position;
    }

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
        [$announcements, $themes] = $this->resolveForDriver(Driver::Banner, position: $this->position);

        return view('filament-announcements::livewire.announcement-positioned.announcement-positioned', [
            'announcements' => $announcements,
            'themes' => $themes,
        ]);
    }
};
