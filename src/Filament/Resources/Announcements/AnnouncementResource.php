<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Pages\CreateAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Pages\EditAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Pages\ListAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Pages\ViewAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\RelationManagers\ActionsRelationManager;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\RelationManagers\AttachmentsRelationManager;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\RelationManagers\TargetsRelationManager;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Schemas\AnnouncementForm;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Schemas\AnnouncementInfolist;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Tables\AnnouncementsTable;
use Rohanadhikari\FilamentAnnouncements\Filament\Widgets\AnnouncementStatsOverviewWidget;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use UnitEnum;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static string|UnitEnum|null $navigationGroup = 'Communication';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return AnnouncementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AnnouncementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AnnouncementsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            TargetsRelationManager::class,
            ActionsRelationManager::class,
            AttachmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnnouncements::route('/'),
            'create' => CreateAnnouncement::route('/create'),
            'view' => ViewAnnouncement::route('/{record}'),
            'edit' => EditAnnouncement::route('/{record}/edit'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            AnnouncementStatsOverviewWidget::class,
        ];
    }

    /**
     * Surfaces how many announcements are still in Draft as a navigation
     * badge, since those are the ones most likely to need attention.
     */
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()
            ->where('status', Status::Draft)
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'gray';
    }
}
