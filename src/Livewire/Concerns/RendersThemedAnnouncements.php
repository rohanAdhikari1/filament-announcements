<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Livewire\Concerns;

use Illuminate\Support\Collection;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedTheme;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeManager;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeRenderer;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Resolves the package's default theme once and renders it per
 * announcement, using each announcement's own `color` column as an
 * override. There is no per-announcement `theme` selection yet (the
 * announcements table has no such column), so every card shares one
 * theme's shape (rounded corners, shadow, glass/gradient) — only the
 * accent color varies.
 */
trait RendersThemedAnnouncements
{
    /**
     * @param  Collection<int, Announcement>  $announcements
     * @return array<int, RenderedTheme>
     */
    protected function renderThemesFor(Collection $announcements): array
    {
        $theme = app(ThemeManager::class)->theme();
        $renderer = app(ThemeRenderer::class);

        return $announcements
            ->mapWithKeys(fn (Announcement $announcement): array => [
                $announcement->id => $renderer->render($theme, $announcement->color),
            ])
            ->all();
    }
}
