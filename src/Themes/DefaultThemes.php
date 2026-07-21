<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Themes;

use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeRegistry;

final class DefaultThemes
{
    public static function register(ThemeRegistry $registry): void
    {
        $registry->register(Theme::Default->value, static fn (): ThemeContract => new DefaultTheme());
        $registry->register(Theme::Minimal->value, static fn (): ThemeContract => new MinimalTheme());
        $registry->register(Theme::Glass->value, static fn (): ThemeContract => new GlassTheme());
        $registry->register(Theme::Gradient->value, static fn (): ThemeContract => new GradientTheme());
        $registry->register(Theme::Modern->value, static fn (): ThemeContract => new ModernTheme());
    }
}
