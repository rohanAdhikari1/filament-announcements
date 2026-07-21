<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Pages;

use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\AnnouncementResource;

class ViewAnnouncement extends ViewRecord
{
    protected static string $resource = AnnouncementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
