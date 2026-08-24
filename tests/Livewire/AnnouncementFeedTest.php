<?php

declare(strict_types=1);

use App\Models\User;
use Livewire\Livewire;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

it('renders visible announcements', function () {
    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Feed item', 'slug' => 'feed-item',
    ]);

    Livewire::test('filament-announcements::announcement-feed')
        ->assertSee('Feed item');
});

it('dismisses an announcement and records it', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Dismiss me', 'slug' => 'dismiss-me',
    ]);
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('filament-announcements::announcement-feed')
        ->call('dismiss', $announcement->id);

    expect($announcement->dismissals()->where('user_id', $user->id)->exists())->toBeTrue();
});
