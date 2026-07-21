<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\RendersThemedAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

/**
 * Deliberately does not track "seen" impressions the way Feed/Sidebar/
 * Latest do — showing an announcement inside an unread indicator that the
 * recipient hasn't opened yet isn't the same thing as it having been seen,
 * and marking it seen just for appearing in a badge count would make the
 * badge undercount on the very next render.
 */
class AnnouncementUnread extends Component
{
    use RendersThemedAnnouncements;

    public bool $open = false;

    public function toggle(): void
    {
        $this->open = ! $this->open;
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

        return view('filament-announcements::livewire.announcement-unread', [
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
            ->resolve(recipient: $recipient, context: $this->context(), excludeDismissed: true)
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
}
