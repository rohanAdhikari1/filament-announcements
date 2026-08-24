<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

/**
 * Every render position (top of page, top of content, sidebar, ...)
 * implements this contract. A position is pure metadata — it declares
 * which Filament render hook it maps to; it does not render anything
 * itself. Resolved through RenderPositionManager, which — like
 * DriverManager/ThemeManager — lets a consuming app register its own
 * position via ::extend() without touching this package's built-ins.
 */
interface RenderPositionContract
{
    /**
     * The unique registry key this position resolves under, e.g.
     * 'top_of_content'.
     */
    public function key(): string;

    /**
     * The Filament\View\PanelsRenderHook value this position renders at.
     */
    public function hook(): string;

    /**
     * Human-readable label for admin form selects.
     */
    public function label(): string;
}
