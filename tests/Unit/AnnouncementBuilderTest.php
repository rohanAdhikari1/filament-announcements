<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\Builders\AnnouncementBuilder as Announcement;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;

it('is immutable across branches from a shared parent', function () {
    $base = Announcement::make()->title('Base');
    $branchA = $base->title('Branch A')->danger();
    $branchB = $base->title('Branch B')->success();

    expect($base->build()->title)->toBe('Base')
        ->and($branchA->build()->title)->toBe('Branch A')
        ->and($branchA->build()->color)->toBe('danger')
        ->and($branchB->build()->title)->toBe('Branch B')
        ->and($branchB->build()->color)->toBe('success');
});

it('lets the last call in a chain win for single-valued fields', function () {
    $data = Announcement::make()->banner()->toast()->modal()->build();

    expect($data->driver->value)->toBe('modal');
});

it('accepts an enum instance and its string value interchangeably', function () {
    $viaEnum = Announcement::make()->priority(Priority::Critical)->build();
    $viaString = Announcement::make()->priority('critical')->build();

    expect($viaEnum->priority)->toBe($viaString->priority);
});

it('scopes audience rules added via the flat shortcuts', function () {
    $data = Announcement::make()->roles(['admin', 'editor'])->build();

    expect($data->audienceRules)->toHaveCount(2)
        ->and($data->audienceRules[0]->targetValue)->toBe('admin');
});

it('marks only rules added inside exclude() as exclusions', function () {
    $data = Announcement::make()
        ->audience(fn ($a) => $a->roles(['admin']))
        ->exclude(fn ($a) => $a->users([42]))
        ->build();

    $byExclusion = collect($data->audienceRules)->groupBy(fn ($rule) => $rule->isExclusion ? 'excluded' : 'included');

    expect($byExclusion['included'])->toHaveCount(1)
        ->and($byExclusion['excluded'])->toHaveCount(1);
});

it('persists a real Announcement via save(), unlike build() which stays in-memory', function () {
    $saved = Announcement::make('builder-save-terminal')->title('Persisted')->modal()->save();

    expect($saved)->toBeInstanceOf(Rohanadhikari\FilamentAnnouncements\Models\Announcement::class)
        ->and(Rohanadhikari\FilamentAnnouncements\Models\Announcement::whereSlug('builder-save-terminal')->exists())->toBeTrue();
});
