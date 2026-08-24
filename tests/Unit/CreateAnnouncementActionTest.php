<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\Actions\CreateAnnouncementAction;
use Rohanadhikari\FilamentAnnouncements\Builders\AnnouncementBuilder;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;

it('persists an announcement, its targets, and its actions from a built AnnouncementData', function () {
    $data = AnnouncementBuilder::make('save-me')
        ->title('Saved via the builder')
        ->banner()
        ->critical()
        ->roles(['admin'])
        ->actions(fn ($a) => $a->visitUrlAction('Docs', 'https://example.test'))
        ->build();

    $announcement = app(CreateAnnouncementAction::class)->handle($data);

    expect($announcement->exists)->toBeTrue()
        ->and($announcement->title)->toBe('Saved via the builder')
        ->and($announcement->status)->toBe(Status::Draft)
        ->and($announcement->audienceRules())->toHaveCount(1)
        ->and($announcement->actions)->toHaveCount(1);
});

it('applies config defaults when type/priority/driver are left unset', function () {
    $data = AnnouncementBuilder::make('defaults-me')->title('Defaults')->build();

    $announcement = app(CreateAnnouncementAction::class)->handle($data);

    expect($announcement->type->value)->toBe(config('filament-announcements.defaults.type'))
        ->and($announcement->priority->value)->toBe(config('filament-announcements.defaults.priority'))
        ->and($announcement->driver->value)->toBe(config('filament-announcements.defaults.driver'));
});

it('rejects a Closure visibility condition since it cannot be persisted', function () {
    $data = AnnouncementBuilder::make('closure-me')
        ->title('Closure')
        ->visible(fn () => true)
        ->build();

    expect(fn () => app(CreateAnnouncementAction::class)->handle($data))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects visible(false) since there is no column for it', function () {
    $data = AnnouncementBuilder::make('false-me')->title('False')->visible(false)->build();

    expect(fn () => app(CreateAnnouncementAction::class)->handle($data))
        ->toThrow(InvalidArgumentException::class);
});
