<?php

declare(strict_types=1);

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

/**
 * The topbar "What's New" bell — a plain link out to
 * config('filament-announcements.changelog.url'), not a rendered list.
 * This package only tracks whether there's anything unread (by `type`,
 * config('filament-announcements.changelog.types'), default Changelog +
 * ReleaseNotes) to badge the bell; the changelog content itself lives
 * wherever that URL points, not in this package. Visiting the link is
 * the acknowledgment, so everything currently unread is marked read the
 * moment it's clicked.
 */
new class extends Component
{
    public function markAllRead(): void
    {
        $tracking = app(TrackingService::class);
        $recipient = auth()->user();
        $repository = app(TrackingRepositoryContract::class);

        foreach ($this->entries() as $announcement) {
            if ($repository->hasRead($announcement, $recipient)) {
                continue;
            }

            $tracking->recordRead($announcement, $recipient, $this->context());
        }
    }

    public function render(): View
    {
        $recipient = auth()->user();
        $repository = app(TrackingRepositoryContract::class);

        $unreadCount = $this->entries()
            ->reject(fn (Announcement $announcement): bool => $repository->hasRead($announcement, $recipient))
            ->count();

        return view('filament-announcements::livewire.announcement-whats-new.announcement-whats-new', [
            'unreadCount' => $unreadCount,
            'url' => config('filament-announcements.changelog.url'),
        ]);
    }

    /**
     * @return Collection<int, Announcement>
     */
    protected function entries(): Collection
    {
        /** @var array<int, string> $types */
        $types = config('filament-announcements.changelog.types', ['changelog', 'release_notes']);

        return app(VisibleAnnouncementsResolver::class)
            ->resolve(recipient: auth()->user(), context: $this->context())
            ->filter(fn (Announcement $announcement): bool => in_array($announcement->type->value, $types, true))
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
