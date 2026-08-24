<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Support;

final class AnnouncementRenderHook
{
    public const string BEFORE_CONTENT = 'filament-announcements::before-content';

    public const string AFTER_CONTENT = 'filament-announcements::after-content';

    public const string BEFORE_ACTIONS = 'filament-announcements::before-actions';

    public const string AFTER_ACTIONS = 'filament-announcements::after-actions';
}
