<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\Support\DismissBypass;

it('is inactive when no secret is configured, even with a matching query param', function () {
    config()->set('filament-announcements.dismiss_bypass_secret', null);
    request()->merge(['fa_bypass' => 'anything']);

    expect(DismissBypass::isActive())->toBeFalse();
});

it('is inactive when the query param is missing', function () {
    config()->set('filament-announcements.dismiss_bypass_secret', 'super-secret');

    expect(DismissBypass::isActive())->toBeFalse();
});

it('is inactive when the query param does not match the secret', function () {
    config()->set('filament-announcements.dismiss_bypass_secret', 'super-secret');
    request()->merge(['fa_bypass' => 'wrong-value']);

    expect(DismissBypass::isActive())->toBeFalse();
});

it('is active when the query param matches the configured secret', function () {
    config()->set('filament-announcements.dismiss_bypass_secret', 'super-secret');
    request()->merge(['fa_bypass' => 'super-secret']);

    expect(DismissBypass::isActive())->toBeTrue();
});

it('respects a custom query param name', function () {
    config()->set('filament-announcements.dismiss_bypass_secret', 'super-secret');
    config()->set('filament-announcements.dismiss_bypass_param', 'unlock');
    request()->merge(['unlock' => 'super-secret']);

    expect(DismissBypass::isActive())->toBeTrue();
});
