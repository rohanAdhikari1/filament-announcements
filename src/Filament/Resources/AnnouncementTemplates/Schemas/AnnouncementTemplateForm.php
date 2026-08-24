<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;

class AnnouncementTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Template')
                    ->description('Identifies this template in the picker on the announcement form.')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $state, callable $set, ?string $old, Get $get): void {
                                if (blank($get('slug')) || $get('slug') === Str::slug($old)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Textarea::make('description')
                            ->label('Internal notes')
                            ->helperText('For admins choosing between templates — not shown to recipients.')
                            ->rows(2)
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->default(true)
                            ->helperText('Inactive templates are hidden from the picker on the announcement form.'),
                    ])
                    ->columns(2),

                Section::make('Preset classification')
                    ->description('Applied to the announcement when this template is selected. Leave blank to not preset that field.')
                    ->schema([
                        Select::make('type')
                            ->options(AnnouncementType::class)
                            ->native(false),
                        Select::make('priority')
                            ->options(Priority::class)
                            ->native(false),
                        Select::make('driver')
                            ->options(Driver::class)
                            ->native(false),
                    ])
                    ->columns(3),

                Section::make('Preset content')
                    ->description('Filled into the announcement form the moment this template is selected — the admin can still edit anything afterward.')
                    ->schema([
                        TextInput::make('content.title')
                            ->label('Title')
                            ->maxLength(255),
                        Textarea::make('content.description')
                            ->label('Description')
                            ->rows(2)
                            ->columnSpanFull(),
                        RichEditor::make('content.content')
                            ->label('Content')
                            ->json()
                            ->columnSpanFull(),
                        TextInput::make('content.icon')
                            ->label('Icon')
                            ->placeholder('heroicon-o-megaphone')
                            ->maxLength(255),
                        Select::make('content.color')
                            ->label('Color')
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
                        Toggle::make('content.is_sticky')
                            ->label('Sticky'),
                        Toggle::make('content.is_dismissible')
                            ->label('Dismissible')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
