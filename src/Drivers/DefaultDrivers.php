<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers;

use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Managers\DriverRegistry;

final class DefaultDrivers
{
    public static function register(DriverRegistry $registry): void
    {
        $registry->register(Driver::Banner->value, static fn(): DisplayDriverContract => new BannerDriver);
        $registry->register(Driver::Toast->value, static fn(): DisplayDriverContract => new ToastDriver);
        $registry->register(Driver::Modal->value, static fn(): DisplayDriverContract => new ModalDriver);
        $registry->register(Driver::Widget->value, static fn(): DisplayDriverContract => new WidgetDriver);
        $registry->register(Driver::DashboardCard->value, static fn(): DisplayDriverContract => new DashboardCardDriver);
        $registry->register(Driver::Sidebar->value, static fn(): DisplayDriverContract => new SidebarDriver);
        $registry->register(Driver::FloatingCard->value, static fn(): DisplayDriverContract => new FloatingCardDriver);
        $registry->register(Driver::NotificationBell->value, static fn(): DisplayDriverContract => new NotificationBellDriver);
        $registry->register(Driver::Feed->value, static fn(): DisplayDriverContract => new FeedDriver);
        $registry->register(Driver::Timeline->value, static fn(): DisplayDriverContract => new TimelineDriver);
    }
}
