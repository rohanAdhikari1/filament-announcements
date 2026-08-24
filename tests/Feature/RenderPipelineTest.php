<?php

declare(strict_types=1);

use App\Models\User;
use Rohanadhikari\FilamentAnnouncements\Contracts\RenderPipelineContract;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Enums\TargetType;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

it('resolves only announcements visible to a specific recipient', function () {
    $alice = User::factory()->create();
    $bob = User::factory()->create();

    $open = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium, 'status' => Status::Published,
        'title' => 'Open', 'slug' => 'open-pipeline', 'driver' => Driver::Banner,
    ]);

    $restricted = Announcement::create([
        'type' => AnnouncementType::Security, 'priority' => Priority::Critical, 'status' => Status::Published,
        'title' => 'Restricted', 'slug' => 'restricted-pipeline', 'driver' => Driver::Toast,
        'audience' => [
            ['type' => TargetType::User->value, 'value' => null, 'id' => $alice->id, 'exclude' => false],
        ],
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
