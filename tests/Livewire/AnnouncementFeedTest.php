<?php

declare(strict_types=1);

use Livewire\Livewire;
use Rohanadhikari\FilamentAnnouncements\Enums\{AnnouncementType, Priority, Status};
use Rohanadhikari\FilamentAnnouncements\Livewire\AnnouncementFeed;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

it('renders visible announcements', function () {
    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Feed item', 'slug' => 'feed-item',
    ]);

    Livewire::test(AnnouncementFeed::class)
        ->assertSee('Feed item');
});

it('dismisses an announcement and records it', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Dismiss me', 'slug' => 'dismiss-me',
    ]);
    $user = \App\Models\User::factory()->create();

    Livewire::actingAs($user)
        ->test(AnnouncementFeed::class)
        ->call('dismiss', $announcement->id);

    expect($announcement->dismissals()->where('user_id', $user->id)->exists())->toBeTrue();
});
