<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnnouncementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Content')
                    ->schema([
                        TextEntry::make('title'),
                        TextEntry::make('slug')
                            ->fontFamily('mono')
                            ->copyable(),
                        TextEntry::make('description')
                            ->columnSpanFull()
                            ->placeholder('—'),
                    ])
                    ->columns(2),

                Section::make('Classification')
                    ->schema([
                        TextEntry::make('type')
                            ->badge(),
                        TextEntry::make('priority')
                            ->badge(),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('driver')
                            ->badge(),
                        TextEntry::make('version')
                            ->placeholder('—'),
                    ])
                    ->columns(4),

                Section::make('Presentation')
                    ->schema([
                        TextEntry::make('theme')
                            ->badge()
                            ->placeholder('Driver default'),
                        TextEntry::make('layout')
                            ->badge()
                            ->placeholder('Driver default'),
                        TextEntry::make('animation')
                            ->badge()
                            ->placeholder('Driver default'),
                        TextEntry::make('position')
                            ->badge()
                            ->placeholder('Driver default'),
                    ])
                    ->columns(4),

                Section::make('Behavior')
                    ->schema([
                        IconEntry::make('is_sticky')
                            ->boolean(),
                        IconEntry::make('is_dismissible')
                            ->boolean(),
                    ])
                    ->columns(2),

                Section::make('Scheduling')
                    ->schema([
                        TextEntry::make('publish_at')
                            ->dateTime()
                            ->placeholder('Not scheduled'),
                        TextEntry::make('expire_at')
                            ->dateTime()
                            ->placeholder('Never expires'),
                        TextEntry::make('timezone')
                            ->placeholder('—'),
                        TextEntry::make('show_strategy')
                            ->label('Show strategy')
                            ->badge(),
                        TextEntry::make('min_version')
                            ->label('Minimum version')
                            ->placeholder('—'),
                    ])
                    ->columns(3),

                Section::make('Engagement')
                    ->description('Read-only counts from the tracking system.')
                    ->schema([
                        TextEntry::make('views_count')
                            ->label('Views')
                            ->counts('views')
                            ->badge()
                            ->color('info'),
                        TextEntry::make('reads_count')
                            ->label('Reads')
                            ->counts('reads')
                            ->badge()
                            ->color('success'),
                        TextEntry::make('dismissals_count')
                            ->label('Dismissals')
                            ->counts('dismissals')
                            ->badge()
                            ->color('gray'),
                        TextEntry::make('audience')
                            ->label('Audience rules')
                            ->state(fn ($record): int => count($record->audience ?? []))
                            ->badge(),
                        TextEntry::make('actions_count')
                            ->label('Actions')
                            ->counts('actions')
                            ->badge(),
                        TextEntry::make('action_events_count')
                            ->label('Action interactions')
                            ->counts('actionEvents')
                            ->badge(),
                    ])
                    ->columns(3),

                Section::make('Organization')
                    ->schema([
                        TextEntry::make('template.name')
                            ->label('Template')
                            ->placeholder('—'),
                        TextEntry::make('panel_id')
                            ->label('Panel')
                            ->placeholder('All panels'),
                        TextEntry::make('creator.name')
                            ->label('Created by')
                            ->placeholder('System'),
                        TextEntry::make('publisher.name')
                            ->label('Published by')
                            ->placeholder('—'),
                    ])
                    ->columns(2),

                Section::make('Advanced')
                    ->schema([
                        KeyValueEntry::make('meta')
                            ->columnSpanFull(),
                    ])
                    ->collapsed(),

                Grid::make(2)
                    ->schema([
                        TextEntry::make('created_at')
                            ->dateTime(),
                        TextEntry::make('updated_at')
                            ->dateTime(),
                    ]),
            ]);
    }
}
