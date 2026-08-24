<?php

declare(strict_types=1);

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Enums\TargetType;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Support\VisibleAnnouncementsResolver;

it('reuses the cached candidate query on a second resolve() call for the same driver', function () {
    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Cached', 'slug' => 'cached-candidate',
        'driver' => Driver::Banner,
    ]);

    $resolver = app(VisibleAnnouncementsResolver::class);

    $resolver->resolve(recipient: null, driver: Driver::Banner);

    DB::flushQueryLog();
    DB::enableQueryLog();

    $resolver->resolve(recipient: null, driver: Driver::Banner);

    expect(DB::getQueryLog())->toBeEmpty();
});

it('invalidates the cache when an announcement is created, published, or updated', function () {
    $resolver = app(VisibleAnnouncementsResolver::class);

    $resolver->resolve(recipient: null, driver: Driver::Banner);

    $created = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Fresh', 'slug' => 'fresh-candidate',
        'driver' => Driver::Banner,
    ]);

    $result = $resolver->resolve(recipient: null, driver: Driver::Banner);

    expect($result->pluck('slug'))->toContain('fresh-candidate');
});

it('hydrates correctly from a real serializing cache driver, not just the array driver', function () {
    // Regression test: caching full Eloquent model instances broke on
    // any store that actually serializes (unlike the array driver used
    // by every other test in this file), surfacing as
    // "Return value must be of type Collection, __PHP_Incomplete_Class
    // returned" on the second, cache-hit call. The `file` driver forces
    // a real serialize()/unserialize() round trip.
    config()->set('filament-announcements.cache.store', 'file');
    Cache::store('file')->flush();

    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'File cached', 'slug' => 'file-cached-candidate',
        'driver' => Driver::Banner,
        'audience' => [
            ['type' => TargetType::User->value, 'value' => null, 'id' => 1, 'exclude' => false],
        ],
    ]);

    // Recipient must match the audience rule above (id 1) — resolve(recipient:
    // null) would be correctly filtered out by audience targeting, which
    // isn't what this test is exercising.
    $recipient = (object) ['id' => 1];
    $resolver = app(VisibleAnnouncementsResolver::class);

    $resolver->resolve(recipient: $recipient, driver: Driver::Banner);

    $result = $resolver->resolve(recipient: $recipient, driver: Driver::Banner);

    expect($result)->toBeInstanceOf(Collection::class)
        ->and($result->pluck('slug'))->toContain('file-cached-candidate')
        ->and($result->firstWhere('slug', 'file-cached-candidate')->audienceRules())->toHaveCount(1)
        ->and($result->firstWhere('slug', 'file-cached-candidate')->type)->toBe(AnnouncementType::Announcement);

    Cache::store('file')->flush();
});

it('does not cache when caching is disabled via config', function () {
    config()->set('filament-announcements.cache.enabled', false);

    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Uncached', 'slug' => 'uncached-candidate',
        'driver' => Driver::Banner,
    ]);

    $resolver = app(VisibleAnnouncementsResolver::class);
    $resolver->resolve(recipient: null, driver: Driver::Banner);

    DB::flushQueryLog();
    DB::enableQueryLog();

    $resolver->resolve(recipient: null, driver: Driver::Banner);

    expect(DB::getQueryLog())->not->toBeEmpty();
});
