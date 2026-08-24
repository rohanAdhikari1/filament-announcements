<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

/**
 * Gives the Feed/Timeline Livewire components (previously only reachable
 * by hand-writing a `<livewire:...>` tag somewhere) a discoverable nav
 * entry — a single page toggling between the two full-history views.
 */
class AnnouncementCenterPage extends Page
{
    public string $activeTab = 'feed';

    protected string $view = 'filament-announcements::filament.pages.announcement-center';

    public static function getNavigationLabel(): string
    {
        return 'Announcements';
    }

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return 'heroicon-o-inbox-stack';
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return config('filament-announcements.changelog.navigation_group', 'Communication');
    }

    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = in_array($tab, ['feed', 'timeline'], true) ? $tab : 'feed';
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }
}
