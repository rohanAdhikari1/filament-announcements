<?php

declare(strict_types=1);

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\RendersThemedAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

/**
 * The topbar bell/badge surface — unlike AnnouncementUnread (which badges
 * every visible announcement regardless of driver), this only counts
 * announcements whose author explicitly picked the "Notification Bell"
 * driver, matching how every other driver scopes to its own surface.
 * Deliberately does not track "seen" for the same reason AnnouncementUnread
 * doesn't: appearing in a badge count isn't the same as having been opened.
 */
new class extends Component
{
    use RendersThemedAnnouncements;

    public bool $open = false;

    public function toggle(): void
    {
        $this->open = !$this->open;
    }

    public function markRead(int $announcementId): void
    {
        $announcement = Announcement::query()->find($announcementId);

        if ($announcement === null) {
            return;
        }

        app(TrackingService::class)->recordRead($announcement, auth()->user(), $this->context());
    }

    public function markAllRead(): void
    {
        $tracking = app(TrackingService::class);

        foreach ($this->unreadAnnouncements() as $announcement) {
            $tracking->recordRead($announcement, auth()->user(), $this->context());
        }
    }

    public function render(): View
    {
        $unread = $this->unreadAnnouncements();

        return view('filament-announcements::livewire.announcement-notification-bell.announcement-notification-bell', [
            'unreadCount' => $unread->count(),
            'announcements' => $unread->take(10),
            'themes' => $this->renderThemesFor($unread->take(10)),
        ]);
    }

    /**
     * @return Collection<int, Announcement>
     */
    protected function unreadAnnouncements(): Collection
    {
        $recipient = auth()->user();
        $repository = app(TrackingRepositoryContract::class);

        return app(VisibleAnnouncementsResolver::class)
            ->resolve(recipient: $recipient, context: $this->context(), driver: Driver::NotificationBell, excludeDismissed: true)
            ->reject(fn (Announcement $announcement): bool => $repository->hasRead($announcement, $recipient))
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    protected function context(): array
    {
        return [
            'session_id' => session()->getId(),
        ];
    }
};
