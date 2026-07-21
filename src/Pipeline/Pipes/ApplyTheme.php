<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeManager;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeRenderer;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Pipeline\RenderContext;

final class ApplyTheme
{
    public function __construct(
        private readonly ThemeManager $themeManager,
        private readonly ThemeRenderer $themeRenderer,
    ) {}

    public function handle(RenderContext $context, Closure $next): RenderContext
    {
        $theme = $this->themeManager->theme();

        $context->themes = $context->candidates
            ->mapWithKeys(fn (Announcement $announcement): array => [
                $announcement->id => $this->themeRenderer->render($theme, $announcement->color),
            ])
            ->all();

        return $next($context);
    }
}
