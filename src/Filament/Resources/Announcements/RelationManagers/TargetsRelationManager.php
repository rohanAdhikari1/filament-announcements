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
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Rohanadhikari\FilamentAnnouncements\Enums\TargetType;

class TargetsRelationManager extends RelationManager
{
    protected static string $relationship = 'targets';

    protected static ?string $title = 'Audience';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('target_type')
                    ->label('Target type')
                    ->options(TargetType::class)
                    ->required()
                    ->native(false),
                TextInput::make('target_value')
                    ->label('Value')
                    ->helperText('E.g. a role name, permission name, panel id, or locale code.')
                    ->maxLength(255),
                TextInput::make('target_id')
                    ->label('ID')
                    ->numeric()
                    ->helperText('For rule types that target a specific record, e.g. a user or team ID.'),
                Toggle::make('is_exclusion')
                    ->label('Exclusion rule')
                    ->helperText('If enabled, matching this rule excludes the recipient instead of including them.'),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('target_value')
            ->columns([
                TextColumn::make('target_type')
                    ->badge(),
                TextColumn::make('target_value')
                    ->placeholder('—'),
                TextColumn::make('target_id')
                    ->placeholder('—'),
                IconColumn::make('is_exclusion')
                    ->label('Excludes')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('target_type')
                    ->options(TargetType::class),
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
