<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\ReplicateAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

class AnnouncementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn (Announcement $record): ?string => $record->slug),
                TextColumn::make('type')
                    ->badge()
                    ->sortable(),
                TextColumn::make('priority')
                    ->badge()
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy('priority_weight', $direction)),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('driver')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_sticky')
                    ->label('Sticky')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('publish_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('expire_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('views_count')
                    ->label('Views')
                    ->counts('views')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(AnnouncementType::class),
                SelectFilter::make('priority')
                    ->options(Priority::class),
                SelectFilter::make('status')
                    ->options(Status::class),
                SelectFilter::make('driver')
                    ->options(Driver::class),
                TernaryFilter::make('is_sticky')
                    ->label('Sticky'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('publish')
                    ->label('Publish')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->authorize('publish')
                    ->visible(fn (Announcement $record): bool => $record->status !== Status::Published)
                    ->requiresConfirmation()
                    ->action(fn (Announcement $record) => $record->update(['status' => Status::Published])),
                Action::make('archive')
                    ->label('Archive')
                    ->icon('heroicon-o-archive-box')
                    ->color('gray')
                    ->authorize('archive')
                    ->visible(fn (Announcement $record): bool => $record->status !== Status::Archived)
                    ->requiresConfirmation()
                    ->action(fn (Announcement $record) => $record->update(['status' => Status::Archived])),
                ReplicateAction::make()
                    ->excludeAttributes(['uuid', 'slug', 'status', 'published_by'])
                    ->beforeReplicaSaved(function (Announcement $replica): void {
                        $replica->slug = $replica->slug . '-copy-' . str()->random(6);
                        $replica->status = Status::Draft;
                    }),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')
                        ->label('Publish')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->authorize('publish')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['status' => Status::Published])),
                    BulkAction::make('archive')
                        ->label('Archive')
                        ->icon('heroicon-o-archive-box')
                        ->authorize('archive')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['status' => Status::Archived])),
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
