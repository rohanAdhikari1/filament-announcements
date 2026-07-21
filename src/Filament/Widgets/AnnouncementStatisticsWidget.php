<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementDismissal;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementRead;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementView;

/**
 * Complements AnnouncementStatsOverviewWidget (built with Filament's
 * built-in StatsOverviewWidget base class in the resource phase) with a
 * custom Blade view giving room for a type/priority breakdown and
 * engagement-rate math that a plain Stat card can't express.
 */
class AnnouncementStatisticsWidget extends Widget
{
    protected string $view = 'filament-announcements::filament.widgets.announcement-statistics';

    protected int|string|array $columnSpan = 'full';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $totalViews = AnnouncementView::query()->count();
        $totalReads = AnnouncementRead::query()->count();
        $totalDismissals = AnnouncementDismissal::query()->count();

        return [
            'totalPublished' => Announcement::query()->where('status', Status::Published)->count(),
            'totalViews' => $totalViews,
            'totalReads' => $totalReads,
            'totalDismissals' => $totalDismissals,
            'readRate' => $this->rate($totalReads, $totalViews),
            'dismissalRate' => $this->rate($totalDismissals, $totalViews),
            'byType' => $this->countsByColumn('type', AnnouncementType::class),
            'byPriority' => $this->countsByColumn('priority', Priority::class),
        ];
    }

    /**
     * @param  class-string<AnnouncementType>|class-string<Priority>  $enumClass
     * @return array<string, array{label: string, count: int}>
     */
    private function countsByColumn(string $column, string $enumClass): array
    {
        $counts = Announcement::query()
            ->where('status', Status::Published)
            ->select($column, DB::raw('count(*) as aggregate'))
            ->groupBy($column)
            ->pluck('aggregate', $column);

        $result = [];

        foreach ($counts as $value => $count) {
            $case = $enumClass::tryFrom((string) $value);

            $result[(string) $value] = [
                'label' => $case?->getLabel() ?? (string) $value,
                'count' => (int) $count,
            ];
        }

        return $result;
    }

    private function rate(int $numerator, int $denominator): float
    {
        if ($denominator === 0) {
            return 0.0;
        }

        return round(($numerator / $denominator) * 100, 1);
    }
}
