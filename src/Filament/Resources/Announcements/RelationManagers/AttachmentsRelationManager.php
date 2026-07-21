<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementAttachment;

class AttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'attachments';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('path')
                    ->label('File')
                    ->disk('public')
                    ->directory('announcement-attachments')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('original_name')
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('original_name')
                    ->label('File'),
                TextColumn::make('mime_type')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('size')
                    ->formatStateUsing(fn (int $state): string => number_format($state / 1024, 1) . ' KB'),
            ])
            ->headerActions([
                CreateAction::make()
                    // FileUpload only manages the stored path; the rest of
                    // the row's metadata is derived from the underlying
                    // uploaded file here rather than being editable by hand.
                    ->mutateFormDataUsing(function (array $data): array {
                        $path = $data['path'] ?? null;

                        if (is_string($path) && Storage::disk('public')->exists($path)) {
                            $data['disk'] = 'public';
                            $data['original_name'] ??= basename($path);
                            $data['mime_type'] ??= Storage::disk('public')->mimeType($path);
                            $data['size'] ??= Storage::disk('public')->size($path);
                        }

                        return $data;
                    }),
            ])
            ->recordActions([
                Action::make('download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(fn (AnnouncementAttachment $record) => Storage::disk($record->disk)
                        ->download($record->path, $record->original_name)),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
