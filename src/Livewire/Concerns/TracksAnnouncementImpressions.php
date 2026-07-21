<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire\Concerns;

use Illuminate\Support\Collection;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;

/**
 * Fires a "seen" event the first time an announcement appears in a
 * component's resolved output, and never again for the lifetime of that
 * component instance — re-renders triggered by dismiss/filter actions
 * would otherwise re-fire an impression for announcements already shown.
 */
trait TracksAnnouncementImpressions
{
    /**
     * @var array<int, bool>
     */
    public array $seenAnnouncementIds = [];

    /**
     * @param  Collection<int, Announcement>  $announcements
     */
    protected function trackSeen(Collection $announcements): void
    {
        $tracking = app(TrackingService::class);

        foreach ($announcements as $announcement) {
            if (isset($this->seenAnnouncementIds[$announcement->id])) {
                continue;
            }

            $this->seenAnnouncementIds[$announcement->id] = true;
            $tracking->recordSeen($announcement, auth()->user(), $this->context());
        }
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
