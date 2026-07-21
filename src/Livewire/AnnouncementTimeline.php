<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Component;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Livewire\Concerns\ResolvesDriverAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

class AnnouncementTimeline extends Component
{
    use ResolvesDriverAnnouncements;

    public int $limit = 20;

    public function render(): View
    {
        [$announcements, $themes] = $this->resolveForDriver(Driver::Timeline, limit: $this->limit);

        return view('filament-announcements::livewire.announcement-timeline', [
            'groups' => $this->groupByDate($announcements),
            'themes' => $themes,
        ]);
    }

    /**
     * @param  Collection<int, Announcement>  $announcements
     * @return Collection<string, Collection<int, Announcement>>
     */
    protected function groupByDate(Collection $announcements): Collection
    {
        return $announcements
            ->sortByDesc(fn (Announcement $announcement) => $announcement->publish_at ?? $announcement->created_at)
            ->groupBy(
                fn (Announcement $announcement): string => ($announcement->publish_at ?? $announcement->created_at)
                    ->toDateString(),
            );
    }
}
