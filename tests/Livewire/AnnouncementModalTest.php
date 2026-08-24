<?php

declare(strict_types=1);

use App\Models\User;
use Livewire\Livewire;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

it('offers no close control when not dismissible and no bypass is active', function () {
    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Blocking modal', 'slug' => 'blocking-modal',
        'driver' => Driver::Modal, 'is_dismissible' => false,
    ]);

    Livewire::test('filament-announcements::announcement-modal')
        ->assertDontSee('&times;', escape: false);
});

it('shows a close control once the secret bypass query param is present', function () {
    config()->set('filament-announcements.dismiss_bypass_secret', 'super-secret');

    Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Bypassable modal', 'slug' => 'bypassable-modal',
        'driver' => Driver::Modal, 'is_dismissible' => false,
    ]);

    Livewire::withQueryParams(['fa_bypass' => 'super-secret'])
        ->test('filament-announcements::announcement-modal')
        ->assertSee('&times;', escape: false);
});

it('still dismisses and records it when the announcement is actually dismissible', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Dismissible modal', 'slug' => 'dismissible-modal',
        'driver' => Driver::Modal, 'is_dismissible' => true,
    ]);
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('filament-announcements::announcement-modal')
        ->assertSee('&times;', escape: false)
        ->call('dismiss', $announcement->id)
        ->assertSet('open', false);

    expect($announcement->dismissals()->where('user_id', $user->id)->exists())->toBeTrue();
});
