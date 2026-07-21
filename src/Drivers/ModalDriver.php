<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\Concerns\RendersAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;
use Rohanadhikari\FilamentAnnouncements\Livewire\AnnouncementModal;

final class ModalDriver implements DisplayDriverContract
{
    use RendersAnnouncement;

    public function driverEnum(): Driver
    {
        return Driver::Modal;
    }

    public function view(): string
    {
        return 'filament-announcements::drivers.modal';
    }

    public function component(): ?string
    {
        return AnnouncementModal::class;
    }

    public function supportsMultiple(): bool
    {
        // A modal blocks interaction until acknowledged; stacking a second
        // one on top would be a poor experience, so only one at a time.
        return false;
    }

    public function defaultTheme(): Theme
    {
        return Theme::Glass;
    }
}
