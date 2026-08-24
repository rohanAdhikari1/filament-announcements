<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Schemas;

use DateTimeZone;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Rohanadhikari\FilamentAnnouncements\Enums\Animation;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Layout;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\ShowStrategy;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;
use Rohanadhikari\FilamentAnnouncements\Managers\AudienceResolverManager;
use Rohanadhikari\FilamentAnnouncements\Managers\RenderPositionManager;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementTemplate;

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
                            ->live()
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
                            ->live()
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
                        TextInput::make('version')
                            ->placeholder('v5.2.0')
                            ->maxLength(255)
                            ->visible(fn (Get $get): bool => in_array($get('type'), [
                                AnnouncementType::Changelog->value,
                                AnnouncementType::ReleaseNotes->value,
                            ], true))
                            ->helperText('Shown as the version badge on the Changelog page.'),
                    ])
                    ->columns(3),

                Section::make('Presentation')
                    ->description('Overrides the driver\'s own defaults. Leave blank to inherit them.')
                    ->schema([
                        Select::make('theme')
                            ->options(Theme::class)
                            ->native(false)
                            ->placeholder('Driver default'),
                        Select::make('layout')
                            ->options(Layout::class)
                            ->native(false)
                            ->placeholder('Driver default'),
                        Select::make('animation')
                            ->options(Animation::class)
                            ->native(false)
                            ->placeholder('Driver default'),
                        Select::make('position')
                            ->options(fn (): array => collect(app(RenderPositionManager::class)->available())
                                ->mapWithKeys(fn (string $key): array => [
                                    $key => app(RenderPositionManager::class)->resolve($key)->label(),
                                ])
                                ->all())
                            ->native(false)
                            ->placeholder('Driver default (top of content)')
                            ->visible(fn (Get $get): bool => $get('driver') === Driver::Banner->value)
                            ->helperText('Only applies to the Banner driver — other drivers render at their own fixed position.'),
                    ])
                    ->columns(4),

                Section::make('Audience')
                    ->description('Rules controlling who sees this announcement. Leave empty for everyone. Each type is resolved through a registered TargetStrategyContract — add your own via AudienceResolverManager::extend() and it appears here automatically.')
                    ->schema([
                        Repeater::make('audience')
                            ->label('Rules')
                            ->schema([
                                Select::make('type')
                                    ->label('Target type')
                                    ->options(fn (): array => collect(app(AudienceResolverManager::class)->availableStrategies())
                                        ->mapWithKeys(fn (string $key): array => [$key => Str::headline($key)])
                                        ->all())
                                    ->required()
                                    ->searchable()
                                    ->native(false),
                                TextInput::make('value')
                                    ->label('Value')
                                    ->helperText('E.g. a role name, permission name, panel id, or locale code.'),
                                TextInput::make('id')
                                    ->label('ID')
                                    ->numeric()
                                    ->helperText('For rule types that target a specific record, e.g. a user or team ID.'),
                                Toggle::make('exclude')
                                    ->label('Exclusion rule')
                                    ->helperText('Excludes matching recipients instead of including them.'),
                            ])
                            ->columns(4)
                            ->addActionLabel('Add rule')
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ]),

                Section::make('Behavior')
                    ->schema([
                        Toggle::make('is_sticky')
                            ->helperText('Stays pinned above other announcements using the same driver.'),
                        Toggle::make('is_dismissible')
                            ->default(true)
                            ->helperText(fn (Get $get): string => $get('driver') === Driver::Modal->value
                                ? 'Whether a recipient can dismiss it themselves. Turning this off is strictly enforced — no close button, backdrop click, or Escape key will work anywhere. Give visitors a way forward via an action on the Actions tab, or the dismiss_bypass_secret escape hatch is the only other way past it.'
                                : 'Whether a recipient can dismiss it themselves. Turning this off is strictly enforced on every surface.'),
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
                            ->relationship('template', 'name', fn (Builder $query): Builder => $query->where('is_active', true))
                            ->searchable()
                            ->preload()
                            ->live()
                            ->native(false)
                            ->helperText('Fills in the fields below from the template\'s defaults — you can still edit anything afterward.')
                            ->afterStateUpdated(function (?int $state, callable $set): void {
                                if (blank($state)) {
                                    return;
                                }

                                $template = AnnouncementTemplate::find($state);

                                if (!$template instanceof AnnouncementTemplate) {
                                    return;
                                }

                                if (filled($template->type)) {
                                    $set('type', $template->type->value);
                                }

                                if (filled($template->priority)) {
                                    $set('priority', $template->priority->value);
                                }

                                if (filled($template->driver)) {
                                    $set('driver', $template->driver->value);
                                }

                                $content = $template->content ?? [];

                                foreach (['title', 'description', 'content', 'icon', 'color', 'is_sticky', 'is_dismissible'] as $field) {
                                    if (array_key_exists($field, $content)) {
                                        $set($field, $content[$field]);
                                    }
                                }

                                if (filled($content['title'] ?? null)) {
                                    $set('slug', Str::slug($content['title']));
                                }
                            }),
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
