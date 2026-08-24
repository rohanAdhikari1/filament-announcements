<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\Pages\CreateAnnouncementTemplate;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\Pages\EditAnnouncementTemplate;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\Pages\ListAnnouncementTemplates;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\Schemas\AnnouncementTemplateForm;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\Tables\AnnouncementTemplatesTable;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementTemplate;
use UnitEnum;

class AnnouncementTemplateResource extends Resource
{
    protected static ?string $model = AnnouncementTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-duplicate';

    protected static string|UnitEnum|null $navigationGroup = 'Communication';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AnnouncementTemplateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnnouncementTemplatesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnnouncementTemplates::route('/'),
            'create' => CreateAnnouncementTemplate::route('/create'),
            'edit' => EditAnnouncementTemplate::route('/{record}/edit'),
        ];
    }
}
