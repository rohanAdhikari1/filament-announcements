<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\RenderPositions;

use Filament\View\PanelsRenderHook;
use Rohanadhikari\FilamentAnnouncements\Contracts\RenderPositionContract;
use Rohanadhikari\FilamentAnnouncements\Enums\RenderPosition;
use Rohanadhikari\FilamentAnnouncements\Managers\RenderPositionManager;
use Rohanadhikari\FilamentAnnouncements\Support\SimpleRenderPosition;

/**
 * Registers the package's built-in render positions against a
 * RenderPositionManager — mirrors DefaultDrivers/DefaultThemes. Kept as
 * its own class so "what ships out of the box" is a single, obvious
 * place to read.
 */
final class DefaultRenderPositions
{
    public static function register(RenderPositionManager $manager): void
    {
        $manager->extend(
            RenderPosition::TopOfPage->value,
            static fn (): RenderPositionContract => new SimpleRenderPosition(
                RenderPosition::TopOfPage->value,
                PanelsRenderHook::TOPBAR_BEFORE,
                RenderPosition::TopOfPage->getLabel(),
            ),
        );

        $manager->extend(
            RenderPosition::TopOfContent->value,
            static fn (): RenderPositionContract => new SimpleRenderPosition(
                RenderPosition::TopOfContent->value,
                PanelsRenderHook::CONTENT_START,
                RenderPosition::TopOfContent->getLabel(),
            ),
        );

        $manager->extend(
            RenderPosition::ContentFooter->value,
            static fn (): RenderPositionContract => new SimpleRenderPosition(
                RenderPosition::ContentFooter->value,
                PanelsRenderHook::CONTENT_END,
                RenderPosition::ContentFooter->getLabel(),
            ),
        );

        $manager->extend(
            RenderPosition::PageFooter->value,
            static fn (): RenderPositionContract => new SimpleRenderPosition(
                RenderPosition::PageFooter->value,
                PanelsRenderHook::FOOTER,
                RenderPosition::PageFooter->getLabel(),
            ),
        );

        $manager->extend(
            RenderPosition::NavbarHeader->value,
            static fn (): RenderPositionContract => new SimpleRenderPosition(
                RenderPosition::NavbarHeader->value,
                PanelsRenderHook::TOPBAR_START,
                RenderPosition::NavbarHeader->getLabel(),
            ),
        );

        $manager->extend(
            RenderPosition::NavbarFooter->value,
            static fn (): RenderPositionContract => new SimpleRenderPosition(
                RenderPosition::NavbarFooter->value,
                PanelsRenderHook::TOPBAR_END,
                RenderPosition::NavbarFooter->getLabel(),
            ),
        );

        $manager->extend(
            RenderPosition::Sidebar->value,
            static fn (): RenderPositionContract => new SimpleRenderPosition(
                RenderPosition::Sidebar->value,
                PanelsRenderHook::SIDEBAR_START,
                RenderPosition::Sidebar->getLabel(),
            ),
        );

        $manager->extend(
            RenderPosition::Overlay->value,
            static fn (): RenderPositionContract => new SimpleRenderPosition(
                RenderPosition::Overlay->value,
                PanelsRenderHook::BODY_END,
                RenderPosition::Overlay->getLabel(),
            ),
        );
    }
}
