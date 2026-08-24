<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

enum Driver: string implements HasLabel
{
    case Banner = 'banner';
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
            self::Banner, self::Sidebar, self::DashboardCard, self::Widget => DisplayType::Inline,
            self::Toast, self::Modal, self::FloatingCard => DisplayType::Overlay,
            self::NotificationBell => DisplayType::Indicator,
            self::Feed, self::Timeline => DisplayType::List,
        };
    }

    /**
     * The RenderPositionManager key this driver renders at by default
     * when an announcement doesn't explicitly set its own `position`.
     * Only Banner's default is actually overridable per-announcement
     * (see AnnouncementForm's Position field) — the rest are intrinsic
     * to what the driver is (a modal is always an overlay).
     */
    public function defaultPosition(): string
    {
        return match ($this) {
            self::Banner => RenderPosition::TopOfContent->value,
            self::Toast, self::Modal, self::FloatingCard => RenderPosition::Overlay->value,
            self::Sidebar => RenderPosition::Sidebar->value,
            self::NotificationBell => RenderPosition::NavbarFooter->value,
            self::Widget, self::DashboardCard, self::Feed, self::Timeline => RenderPosition::Overlay->value,
        };
    }
}
