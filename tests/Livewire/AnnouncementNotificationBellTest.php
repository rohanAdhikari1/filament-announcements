<?php

declare(strict_types=1);

use App\Models\User;
use Livewire\Livewire;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

it('badges unread notification-bell announcements, not announcements from other drivers', function () {
    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Bell item', 'slug' => 'bell-item',
        'driver' => Driver::NotificationBell,
    ]);
    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Banner item', 'slug' => 'banner-item-bell',
        'driver' => Driver::Banner,
    ]);

    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('filament-announcements::announcement-notification-bell')
        ->assertSet('open', false)
        ->call('toggle')
        ->assertSet('open', true)
        ->assertSee('Bell item')
        ->assertDontSee('Banner item');
});

it('clears the unread count once marked read', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Mark me read', 'slug' => 'mark-me-read-bell',
        'driver' => Driver::NotificationBell,
    ]);
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('filament-announcements::announcement-notification-bell')
        ->call('markRead', $announcement->id);

    expect($announcement->reads()->where('user_id', $user->id)->exists())->toBeTrue();
});
