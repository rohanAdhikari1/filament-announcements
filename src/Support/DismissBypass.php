<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Support;

final class DismissBypass
{
    public static function isActive(): bool
    {
        $secret = (string) config('filament-announcements.dismiss_bypass_secret', '');

        if ($secret === '') {
            return false;
        }

        $param = (string) config('filament-announcements.dismiss_bypass_param', 'fa_bypass');
        $provided = (string) request()->query($param, '');

        if ($provided === '') {
            return false;
        }

        return hash_equals($secret, $provided);
    }
}
