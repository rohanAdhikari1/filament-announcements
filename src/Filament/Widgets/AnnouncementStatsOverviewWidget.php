<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementDismissal;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementRead;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementView;

class AnnouncementStatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Published', (string) Announcement::query()->where('status', Status::Published)->count())
                ->description('Currently visible')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Scheduled', (string) Announcement::query()->where('status', Status::Scheduled)->count())
                ->description('Waiting to publish')
                ->descriptionIcon('heroicon-m-clock')
                ->color('info'),

            Stat::make('Draft', (string) Announcement::query()->where('status', Status::Draft)->count())
                ->description('Needs review')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('gray'),

            Stat::make('Total views', (string) AnnouncementView::query()->count())
                ->descriptionIcon('heroicon-m-eye')
                ->color('info'),

            Stat::make('Total reads', (string) AnnouncementRead::query()->count())
                ->descriptionIcon('heroicon-m-book-open')
                ->color('success'),

            Stat::make('Total dismissals', (string) AnnouncementDismissal::query()->count())
                ->descriptionIcon('heroicon-m-x-mark')
                ->color('gray'),
        ];
    }
}
