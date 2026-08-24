<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Facades\FilamentView;
use Illuminate\Contracts\View\View;
use Rohanadhikari\FilamentAnnouncements\Enums\RenderPosition;
use Rohanadhikari\FilamentAnnouncements\Filament\Pages\AnnouncementCenterPage;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\Announcements\AnnouncementResource;
use Rohanadhikari\FilamentAnnouncements\Filament\Resources\AnnouncementTemplates\AnnouncementTemplateResource;
use Rohanadhikari\FilamentAnnouncements\Filament\Widgets\AnnouncementDashboardCardWidget;
use Rohanadhikari\FilamentAnnouncements\Filament\Widgets\AnnouncementStatisticsWidget;
use Rohanadhikari\FilamentAnnouncements\Managers\RenderPositionManager;

final class AnnouncementsPlugin implements Plugin
{
    private int $cacheTtl = 300;

    private bool $notificationBellEnabled = true;

    /**
     * @return array<int, string>
     */
    public static function bannerPositions(): array
    {
        return [
            RenderPosition::TopOfPage->value,
            RenderPosition::TopOfContent->value,
            RenderPosition::ContentFooter->value,
            RenderPosition::PageFooter->value,
            RenderPosition::NavbarHeader->value,
            RenderPosition::NavbarFooter->value,
        ];
    }

    public static function make(): static
    {
        /** @var static $plugin */
        $plugin = app(self::class);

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
        $panel
            ->resources([
                AnnouncementResource::class,
                AnnouncementTemplateResource::class,
            ])
            ->pages([
                AnnouncementCenterPage::class,
            ])
            ->widgets([
                AnnouncementStatisticsWidget::class,
                AnnouncementDashboardCardWidget::class,
            ]);
    }

    public function boot(Panel $panel): void
    {
        $manager = app(RenderPositionManager::class);

        foreach ($this->resolveEnabledBannerPositions() as $positionKey) {
            if (!$manager->has($positionKey)) {
                continue;
            }

            FilamentView::registerRenderHook(
                $manager->resolve($positionKey)->hook(),
                fn (): View => view(
                    'filament-announcements::filament.render-hooks.positioned',
                    ['position' => $positionKey],
                ),
            );
        }

        if ($manager->has(RenderPosition::Sidebar->value)) {
            FilamentView::registerRenderHook(
                $manager->resolve(RenderPosition::Sidebar->value)->hook(),
                fn (): View => view('filament-announcements::filament.render-hooks.sidebar'),
            );
        }

        if ($manager->has(RenderPosition::Overlay->value)) {
            $overlayHook = $manager->resolve(RenderPosition::Overlay->value)->hook();

            foreach (['modal', 'toast', 'floating-card'] as $overlayView) {
                FilamentView::registerRenderHook(
                    $overlayHook,
                    fn (): View => view("filament-announcements::filament.render-hooks.{$overlayView}"),
                );
            }
        }

        if ($this->notificationBellEnabled && $manager->has(RenderPosition::NavbarFooter->value)) {
            FilamentView::registerRenderHook(
                $manager->resolve(RenderPosition::NavbarFooter->value)->hook(),
                fn (): View => view('filament-announcements::filament.render-hooks.notification-bell'),
            );
        }

        // Self-configuring rather than a separate fluent toggle: the
        // "What's New" bell only makes sense once there's somewhere for
        // it to link to.
        if (filled(config('filament-announcements.changelog.url')) && $manager->has(RenderPosition::NavbarFooter->value)) {
            FilamentView::registerRenderHook(
                $manager->resolve(RenderPosition::NavbarFooter->value)->hook(),
                fn (): View => view('filament-announcements::filament.render-hooks.whats-new'),
            );
        }
    }

    /**
     * Merges config('filament-announcements.positions') on top of
     * bannerPositions() — a key set to false there disables that zone
     * entirely. An app only needs to declare the keys it wants to
     * change; everything else keeps its default (enabled).
     *
     * @return array<int, string>
     */
    public function resolveEnabledBannerPositions(): array
    {
        /** @var array<string, bool> $overrides */
        $overrides = config('filament-announcements.positions', []);

        return array_values(array_filter(
            self::bannerPositions(),
            fn (string $key): bool => $overrides[$key] ?? true,
        ));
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
