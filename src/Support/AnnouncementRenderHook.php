<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Support;

/**
 * Package-defined render hook names, registered/rendered via Filament's
 * own FilamentView::registerRenderHook()/renderHook() — the same
 * mechanism Filament itself uses for PanelsRenderHook, so third-party
 * packages can inject markup around rendered announcements without
 * overriding a whole view.
 */
final class AnnouncementRenderHook
{
    public const string BEFORE_CONTENT = 'filament-announcements::before-content';

    public const string AFTER_CONTENT = 'filament-announcements::after-content';

    public const string BEFORE_ACTIONS = 'filament-announcements::before-actions';

    public const string AFTER_ACTIONS = 'filament-announcements::after-actions';
}
