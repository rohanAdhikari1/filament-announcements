<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedTheme;

/**
 * Turns a ThemeContract (plus an optional per-announcement color override)
 * into a RenderedTheme — normalized, presentation-ready CSS class strings.
 * This is where "theme data" becomes "things a Blade view can echo
 * directly"; it does not touch any view itself.
 */
final class ThemeRenderer
{
    public function render(ThemeContract $theme, ?string $colorOverride = null): RenderedTheme
    {
        $colors = $theme->colors();

        $containerClasses = implode(' ', array_filter([
            $colors['background'] ?? '',
            $colors['border'] ?? '',
            $this->roundedClass($theme->rounded()),
            $this->shadowClass($theme->shadow()),
            $theme->isGlass() ? 'backdrop-blur-md' : null,
        ]));

        return new RenderedTheme(
            key: $theme->key(),
            containerClasses: $containerClasses,
            textClasses: $colors['text'] ?? '',
            iconClasses: $colors['icon'] ?? ($colors['text'] ?? ''),
            accentColor: $colorOverride ?? ($colors['accent'] ?? 'primary'),
            isGlass: $theme->isGlass(),
            isGradient: $theme->isGradient(),
        );
    }

    private function roundedClass(string $rounded): string
    {
        return $rounded === 'none' ? '' : "rounded-{$rounded}";
    }

    private function shadowClass(string $shadow): string
    {
        return $shadow === 'none' ? '' : "shadow-{$shadow}";
    }
}
