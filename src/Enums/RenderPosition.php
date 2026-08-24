<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Convenience constants for the built-in RenderPositionManager keys —
 * IDE ergonomics only. The manager itself resolves by plain string, so
 * RenderPositionManager::extend('custom-key', ...) works without adding
 * a case here; nothing in the resolution path requires this enum.
 */
enum RenderPosition: string implements HasLabel
{
    case TopOfPage = 'top_of_page';
    case TopOfContent = 'top_of_content';
    case ContentFooter = 'content_footer';
    case PageFooter = 'page_footer';
    case NavbarHeader = 'navbar_header';
    case NavbarFooter = 'navbar_footer';
    case Sidebar = 'sidebar';
    case Overlay = 'overlay';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::TopOfPage => 'Top of Page',
            self::TopOfContent => 'Top of Content',
            self::ContentFooter => 'Content Footer',
            self::PageFooter => 'Page Footer',
            self::NavbarHeader => 'Navbar Header',
            self::NavbarFooter => 'Navbar Footer',
            self::Sidebar => 'Sidebar',
            self::Overlay => 'Overlay',
        };
    }
}
