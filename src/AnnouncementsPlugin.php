<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements;

use Filament\Contracts\Plugin;
use Filament\Panel;

final class AnnouncementsPlugin implements Plugin
{
    private string $driver = 'banner';

    private string $position = 'top';

    private int $cacheTtl = 300;

    private bool $notificationBellEnabled = false;

    public static function make(): static
    {
        /** @var static $plugin */
        $plugin = app(static::class);

        return $plugin;
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'filament-announcements';
    }

    public function register(Panel $panel): void
    {
        // Resources, pages, widgets, and render hooks are registered here
        // once their concrete Filament classes exist.
    }

    public function boot(Panel $panel): void
    {
        // Per-panel asset/render-hook wiring that must run only when the
        // panel is in active use is registered here in a later phase.
    }

    public function driver(string $driver): static
    {
        $this->driver = $driver;

        return $this;
    }

    public function getDriver(): string
    {
        return $this->driver;
    }

    public function position(string $position): static
    {
        $this->position = $position;

        return $this;
    }

    public function getPosition(): string
    {
        return $this->position;
    }

    public function cacheTtl(int $seconds): static
    {
        $this->cacheTtl = $seconds;

        return $this;
    }

    public function getCacheTtl(): int
    {
        return $this->cacheTtl;
    }

    public function notificationBell(bool $enabled = true): static
    {
        $this->notificationBellEnabled = $enabled;

        return $this;
    }

    public function hasNotificationBell(): bool
    {
        return $this->notificationBellEnabled;
    }
}
