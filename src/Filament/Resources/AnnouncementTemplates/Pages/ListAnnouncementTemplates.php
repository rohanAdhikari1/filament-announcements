<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\AnnouncementTemplateResource;

class ListAnnouncementTemplates extends ListRecords
{
    protected static string $resource = AnnouncementTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
