<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire\Concerns;

use Illuminate\Support\Collection;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedTheme;
use Rohanadhikari\FilamentAnnouncements\Managers\DriverManager;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeManager;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeRenderer;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Resolves the theme to render each announcement with, using each
 * announcement's own `color` column as an accent override. The theme
 * itself falls back through three levels: the announcement's own `theme`
 * column, then its display driver's declared defaultTheme(), then the
 * package/config-wide default from ThemeManager — so an admin who never
 * touches the Presentation section still gets sensible per-driver
 * defaults (e.g. Modal renders Glass, Sidebar renders Minimal).
 */
trait RendersThemedAnnouncements
{
    /**
     * @param Collection<int, Announcement> $announcements
     *
     * @return array<int, RenderedTheme>
     */
    protected function renderThemesFor(Collection $announcements): array
    {
        $themeManager = app(ThemeManager::class);
        $driverManager = app(DriverManager::class);
        $renderer = app(ThemeRenderer::class);

        return $announcements
            ->mapWithKeys(function (Announcement $announcement) use ($themeManager, $driverManager, $renderer): array {
                $theme = $themeManager->theme(
                    $announcement->theme?->value
                        ?? $driverManager->driver($announcement->driver)->defaultTheme()->value,
                );

                return [$announcement->id => $renderer->render($theme, $announcement->color)];
            })
            ->all();
    }
}
