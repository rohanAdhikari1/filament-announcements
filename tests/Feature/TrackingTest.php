<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Enums\{AnnouncementType, Priority, Status};
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;

it('records a seen event via the events-and-listener flow', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Test', 'slug' => 'tracking-seen',
    ]);
    $user = \App\Models\User::factory()->create();

    app(TrackingService::class)->recordSeen($announcement, $user);

    expect($announcement->views()->count())->toBe(1);
});

it('upserts reads by recipient rather than appending duplicates', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Test', 'slug' => 'tracking-read',
    ]);
    $user = \App\Models\User::factory()->create();
    $tracking = app(TrackingService::class);

    $tracking->recordRead($announcement, $user, readingTimeMs: 1000);
    $tracking->recordRead($announcement, $user, readingTimeMs: 5000);

    expect($announcement->reads()->count())->toBe(1)
        ->and($announcement->reads()->first()->reading_time_ms)->toBe(5000)
        ->and(app(TrackingRepositoryContract::class)->hasRead($announcement, $user))->toBeTrue();
});
