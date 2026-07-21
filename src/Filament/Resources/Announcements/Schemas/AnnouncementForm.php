<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Schemas;

use DateTimeZone;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\ShowStrategy;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Content')
                    ->description('What the announcement says.')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $state, callable $set, ?string $old, Get $get): void {
                                // Only auto-fill the slug while it still
                                // matches the previous title — once an
                                // admin edits the slug by hand, typing in
                                // the title should stop overwriting it.
                                if (blank($get('slug')) || $get('slug') === Str::slug($old)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->json()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Classification')
                    ->schema([
                        Select::make('type')
                            ->label('Type')
                            ->options(AnnouncementType::class)
                            ->required()
                            ->native(false),
                        Select::make('priority')
                            ->options(Priority::class)
                            ->required()
                            ->default(Priority::Medium->value)
                            ->native(false)
                            ->helperText('priority_weight is kept in sync automatically.'),
                        Select::make('status')
                            ->options(Status::class)
                            ->required()
                            ->default(Status::Draft->value)
                            ->native(false),
                        Select::make('driver')
                            ->options(Driver::class)
                            ->required()
                            ->default(Driver::Banner->value)
                            ->native(false),
                        TextInput::make('icon')
                            ->placeholder('heroicon-o-megaphone')
                            ->maxLength(255),
                        Select::make('color')
                            ->options([
                                'primary' => 'Primary',
                                'secondary' => 'Secondary',
                                'gray' => 'Gray',
                                'success' => 'Success',
                                'danger' => 'Danger',
                                'warning' => 'Warning',
                                'info' => 'Info',
                            ])
                            ->native(false),
                    ])
                    ->columns(3),

                Section::make('Behavior')
                    ->schema([
                        Toggle::make('is_sticky')
                            ->helperText('Stays pinned above other announcements using the same driver.'),
                        Toggle::make('is_dismissible')
                            ->default(true)
                            ->helperText('Whether a recipient can dismiss it themselves.'),
                    ])
                    ->columns(2),

                Section::make('Scheduling')
                    ->schema([
                        DateTimePicker::make('publish_at')
                            ->native(false)
                            ->seconds(false),
                        DateTimePicker::make('expire_at')
                            ->native(false)
                            ->seconds(false)
                            ->after('publish_at'),
                        Select::make('timezone')
                            ->options(array_combine(
                                DateTimeZone::listIdentifiers(),
                                DateTimeZone::listIdentifiers(),
                            ))
                            ->searchable()
                            ->native(false),
                        Select::make('show_strategy')
                            ->label('Show strategy')
                            ->options(ShowStrategy::class)
                            ->required()
                            ->default(ShowStrategy::Always->value)
                            ->live()
                            ->native(false),
                        TextInput::make('min_version')
                            ->label('Minimum version')
                            ->visible(fn (Get $get): bool => $get('show_strategy') === ShowStrategy::PerVersion->value)
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Organization')
                    ->schema([
                        Select::make('template_id')
                            ->label('Template')
                            ->relationship('template', 'name')
                            ->searchable()
                            ->preload()
                            ->native(false),
                        TextInput::make('panel_id')
                            ->label('Panel')
                            ->helperText('Restricts this announcement to a single Filament panel ID. Leave blank for all panels.')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Advanced')
                    ->schema([
                        KeyValue::make('meta')
                            ->helperText('Extensible metadata — recurrence configuration for a repeating announcement lives here.')
                            ->columnSpanFull(),
                    ])
                    ->collapsed(),
            ]);
    }
}
