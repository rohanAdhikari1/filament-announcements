<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire\Concerns;

use Illuminate\Support\Collection;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedTheme;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

/**
 * Used by the primary driver-backed surfaces (Banner, Toast, Modal,
 * FloatingCard, Timeline) — unlike the digest-style widgets from the
 * previous phase (Feed, Sidebar, Latest, Unread), which deliberately show
 * announcements regardless of their configured `driver` column, these
 * components are the driver an admin explicitly chose as an
 * announcement's primary surface, so they filter to their own driver.
 */
trait ResolvesDriverAnnouncements
{
    use RendersThemedAnnouncements;
    use TracksAnnouncementImpressions;

    /**
     * @return array{0: Collection<int, Announcement>, 1: array<int, RenderedTheme>}
     */
    protected function resolveForDriver(Driver $driver, ?int $limit = null, ?string $position = null): array
    {
        $announcements = app(VisibleAnnouncementsResolver::class)->resolve(
            recipient: auth()->user(),
            context: $this->context(),
            driver: $driver,
            position: $position,
            excludeDismissed: true,
            limit: $limit,
        );

        $this->trackSeen($announcements);

        return [$announcements, $this->renderThemesFor($announcements)];
    }
}
