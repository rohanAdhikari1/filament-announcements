<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\Enums\{AnnouncementType, Priority, Status};
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

it('generates a uuid automatically on create', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Draft, 'title' => 'Test', 'slug' => 'test-uuid',
    ]);

    expect($announcement->uuid)->not->toBeNull()->and(strlen($announcement->uuid))->toBe(36);
});

it('keeps priority_weight synced whenever priority changes', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Critical,
        'status' => Status::Draft, 'title' => 'Test', 'slug' => 'test-weight',
    ]);

    expect($announcement->priority_weight)->toBe(Priority::Critical->weight());

    $announcement->priority = Priority::Low;
    $announcement->save();

    expect($announcement->fresh()->priority_weight)->toBe(Priority::Low->weight());
});

it('normalizes the slug via Str::slug on write', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Draft, 'title' => 'Test', 'slug' => 'Hello, World! Test',
    ]);

    expect($announcement->slug)->toBe('hello-world-test');
});

it('excludes soft-deleted announcements from the default query', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Draft, 'title' => 'Test', 'slug' => 'test-soft-delete',
    ]);

    $announcement->delete();

    expect(Announcement::find($announcement->id))->toBeNull()
        ->and(Announcement::withTrashed()->find($announcement->id))->not->toBeNull();
});

it('only matches announcements within their schedule window', function () {
    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium, 'status' => Status::Published,
        'title' => 'Active', 'slug' => 'active-one',
    ]);
    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium, 'status' => Status::Published,
        'title' => 'Expired', 'slug' => 'expired-one',
        'publish_at' => now()->subDays(5), 'expire_at' => now()->subDay(),
    ]);

    expect(Announcement::withinScheduleWindow()->pluck('slug')->all())->toBe(['active-one']);
});
