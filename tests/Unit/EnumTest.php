<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\DisplayType;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;

it('assigns a descending numeric weight to each priority', function () {
    expect(Priority::Critical->weight())->toBeGreaterThan(Priority::High->weight())
        ->and(Priority::High->weight())->toBeGreaterThan(Priority::Medium->weight())
        ->and(Priority::Medium->weight())->toBeGreaterThan(Priority::Low->weight())
        ->and(Priority::Low->weight())->toBeGreaterThan(Priority::Info->weight());
});

it('maps every driver to a display type with no gaps', function () {
    foreach (Driver::cases() as $driver) {
        expect($driver->displayType())->toBeInstanceOf(DisplayType::class);
    }
});

it('maps overlay drivers correctly', function () {
    expect(Driver::Toast->displayType())->toBe(DisplayType::Overlay)
        ->and(Driver::Modal->displayType())->toBe(DisplayType::Overlay)
        ->and(Driver::FloatingCard->displayType())->toBe(DisplayType::Overlay);
});
