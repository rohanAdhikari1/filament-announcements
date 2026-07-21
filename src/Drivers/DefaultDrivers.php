<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Managers\DriverRegistry;

/**
 * Registers the package's built-in drivers against a DriverRegistry. Kept
 * as its own class (rather than inlined in the service provider) so the
 * "what ships out of the box" list is a single, obvious place to read —
 * and so a consuming application could swap it for its own registrar
 * entirely if it wanted a different default set.
 */
final class DefaultDrivers
{
    public static function register(DriverRegistry $registry): void
    {
        $registry->register(Driver::Banner->value, static fn (): DisplayDriverContract => new BannerDriver());
        $registry->register(Driver::Toast->value, static fn (): DisplayDriverContract => new ToastDriver());
        $registry->register(Driver::Modal->value, static fn (): DisplayDriverContract => new ModalDriver());
        $registry->register(Driver::Widget->value, static fn (): DisplayDriverContract => new WidgetDriver());
        $registry->register(Driver::Sidebar->value, static fn (): DisplayDriverContract => new SidebarDriver());
        $registry->register(Driver::FloatingCard->value, static fn (): DisplayDriverContract => new FloatingCardDriver());
        $registry->register(Driver::Feed->value, static fn (): DisplayDriverContract => new FeedDriver());
        $registry->register(Driver::Timeline->value, static fn (): DisplayDriverContract => new TimelineDriver());
    }
}
