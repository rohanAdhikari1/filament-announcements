<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\Contracts\RenderPipelineContract;
use Rohanadhikari\FilamentAnnouncements\Enums\{AnnouncementType, Driver, Priority, Status, TargetType};
use Rohanadhikari\FilamentAnnouncements\Models\{Announcement, AnnouncementTarget};

it('resolves only announcements visible to a specific recipient', function () {
    $alice = \App\Models\User::factory()->create();
    $bob = \App\Models\User::factory()->create();

    $open = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium, 'status' => Status::Published,
        'title' => 'Open', 'slug' => 'open-pipeline', 'driver' => Driver::Banner,
    ]);

    $restricted = Announcement::create([
        'type' => AnnouncementType::Security, 'priority' => Priority::Critical, 'status' => Status::Published,
        'title' => 'Restricted', 'slug' => 'restricted-pipeline', 'driver' => Driver::Toast,
    ]);
    AnnouncementTarget::create([
        'announcement_id' => $restricted->id, 'target_type' => TargetType::User, 'target_id' => $alice->id,
    ]);

    $pipeline = app(RenderPipelineContract::class);

    $aliceResult = collect($pipeline->render($alice))->flatten()->pluck('announcement.slug');
    $bobResult = collect($pipeline->render($bob))->flatten()->pluck('announcement.slug');

    expect($aliceResult)->toContain('open-pipeline', 'restricted-pipeline')
        ->and($bobResult)->toContain('open-pipeline')
        ->and($bobResult)->not->toContain('restricted-pipeline');
});

it('groups the result by driver key', function () {
    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium, 'status' => Status::Published,
        'title' => 'Banner', 'slug' => 'grouping-banner', 'driver' => Driver::Banner,
    ]);

    $result = app(RenderPipelineContract::class)->render(null);

    expect($result)->toHaveKey('banner');
});
