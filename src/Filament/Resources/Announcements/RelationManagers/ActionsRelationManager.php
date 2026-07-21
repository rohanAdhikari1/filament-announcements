<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Rohanadhikari\FilamentAnnouncements\Enums\ActionType;

class ActionsRelationManager extends RelationManager
{
    protected static string $relationship = 'actions';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->required()
                    ->maxLength(255),
                Select::make('action_type')
                    ->label('Action type')
                    ->options(ActionType::class)
                    ->required()
                    ->live()
                    ->native(false),
                TextInput::make('url')
                    ->url()
                    ->maxLength(2048)
                    ->visible(fn (Get $get): bool => in_array($get('action_type'), ['visit_url', 'download'], true)),
                TextInput::make('handler')
                    ->helperText('Class@method or invokable class-string reference.')
                    ->visible(fn (Get $get): bool => in_array(
                        $get('action_type'),
                        ['livewire_action', 'filament_action', 'custom'],
                        true,
                    ))
                    ->maxLength(255),
                Select::make('color')
                    ->options([
                        'primary' => 'Primary',
                        'gray' => 'Gray',
                        'success' => 'Success',
                        'danger' => 'Danger',
                        'warning' => 'Warning',
                        'info' => 'Info',
                    ])
                    ->native(false),
                TextInput::make('icon')
                    ->placeholder('heroicon-o-arrow-top-right-on-square')
                    ->maxLength(255),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Toggle::make('requires_confirmation'),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('label')
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('label'),
                TextColumn::make('action_type')
                    ->badge(),
                TextColumn::make('url')
                    ->limit(40)
                    ->placeholder('—'),
                IconColumn::make('requires_confirmation')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
