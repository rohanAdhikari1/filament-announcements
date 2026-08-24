<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\AnnouncementsPlugin;
use Rohanadhikari\FilamentAnnouncements\Enums\RenderPosition;
use Rohanadhikari\FilamentAnnouncements\Managers\RenderPositionManager;

it('lists the 6 banner-family zones by default, each resolvable through RenderPositionManager', function () {
    $positions = AnnouncementsPlugin::bannerPositions();

    expect($positions)->toEqualCanonicalizing([
        RenderPosition::TopOfPage->value,
        RenderPosition::TopOfContent->value,
        RenderPosition::ContentFooter->value,
        RenderPosition::PageFooter->value,
        RenderPosition::NavbarHeader->value,
        RenderPosition::NavbarFooter->value,
    ]);

    $manager = app(RenderPositionManager::class);

    foreach ($positions as $key) {
        expect($manager->has($key))->toBeTrue()
            ->and($manager->resolve($key)->hook())->toBeString()->toStartWith('panels::');
    }
});

it('lets config disable an individual zone without touching the rest', function () {
    config()->set('filament-announcements.positions', [
        'content_footer' => false,
    ]);

    $enabled = AnnouncementsPlugin::make()->resolveEnabledBannerPositions();

    expect($enabled)->not->toContain(RenderPosition::ContentFooter->value)
        ->and($enabled)->toContain(RenderPosition::TopOfContent->value);
});
