<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\Enums\{AnnouncementType, Priority, Status};
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\AnnouncementResource;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\Pages\{CreateAnnouncement, EditAnnouncement, ListAnnouncements};
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

it('lists announcements', function () {
    $announcement = Announcement::create([
        'type' => AnnouncementType::Announcement, 'priority' => Priority::Medium,
        'status' => Status::Published, 'title' => 'Resource item', 'slug' => 'resource-item',
    ]);

    livewire(ListAnnouncements::class)->assertCanSeeTableRecords([$announcement]);
});

it('creates an announcement through the form', function () {
    livewire(CreateAnnouncement::class)
        ->fillForm([
            'title' => 'New announcement',
            'slug' => 'new-announcement',
            'type' => AnnouncementType::Announcement->value,
            'priority' => Priority::Medium->value,
            'status' => Status::Draft->value,
            'driver' => 'banner',
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Announcement::whereSlug('new-announcement')->exists())->toBeTrue();
});

it('validates required fields', function () {
    livewire(CreateAnnouncement::class)
        ->fillForm(['title' => null])
        ->call('create')
        ->assertHasFormErrors(['title' => 'required']);
});
