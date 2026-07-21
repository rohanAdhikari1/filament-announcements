<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

enum Driver: string implements HasLabel
{
    case Banner = 'banner';
    case TopBar = 'top_bar';
    case BottomBar = 'bottom_bar';
    case Toast = 'toast';
    case Modal = 'modal';
    case Widget = 'widget';
    case Sidebar = 'sidebar';
    case DashboardCard = 'dashboard_card';
    case FloatingCard = 'floating_card';
    case NotificationBell = 'notification_bell';
    case Feed = 'feed';
    case Timeline = 'timeline';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Banner => 'Banner',
            self::TopBar => 'Top Bar',
            self::BottomBar => 'Bottom Bar',
            self::Toast => 'Toast',
            self::Modal => 'Modal',
            self::Widget => 'Widget',
            self::Sidebar => 'Sidebar',
            self::DashboardCard => 'Dashboard Card',
            self::FloatingCard => 'Floating Card',
            self::NotificationBell => 'Notification Bell',
            self::Feed => 'Feed',
            self::Timeline => 'Timeline',
        };
    }

    /**
     * The rendering-behavior category this driver belongs to.
     */
    public function displayType(): DisplayType
    {
        return match ($this) {
            self::Banner, self::TopBar, self::BottomBar, self::Sidebar, self::DashboardCard, self::Widget => DisplayType::Inline,
            self::Toast, self::Modal, self::FloatingCard => DisplayType::Overlay,
            self::NotificationBell => DisplayType::Indicator,
            self::Feed, self::Timeline => DisplayType::List,
        };
    }
}
