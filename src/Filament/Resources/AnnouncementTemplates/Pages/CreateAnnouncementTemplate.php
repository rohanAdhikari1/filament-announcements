<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\Pages;

use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\AnnouncementTemplateResource;

class CreateAnnouncementTemplate extends CreateRecord
{
    protected static string $resource = AnnouncementTemplateResource::class;

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] ??= Filament::auth()->id();

        return $data;
    }
}
