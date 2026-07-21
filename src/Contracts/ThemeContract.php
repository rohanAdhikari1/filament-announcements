<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

/**
 * Every theme implements this contract. A theme is a bundle of appearance
 * tokens (colors, corner radius, shadow depth, glass/gradient flags) — it
 * describes *what* an announcement should look like; turning that
 * description into actual CSS classes is ThemeRenderer's job, and turning
 * those classes into markup is a later, frontend phase.
 */
interface ThemeContract
{
    /**
     * The unique registry key this theme resolves under (matches a Theme
     * enum value for built-ins, e.g. 'glass', or an arbitrary string for a
     * developer-registered theme).
     */
    public function key(): string;

    public function label(): string;

    /**
     * Named color tokens. Recognized keys: background, border, text,
     * icon, accent — any of which a custom theme may omit, in which case
     * ThemeRenderer falls back to a sensible default.
     *
     * @return array<string, string>
     */
    public function colors(): array;

    /**
     * Whether a translucent, backdrop-blurred surface should be applied.
     */
    public function isGlass(): bool;

    /**
     * Whether the background is a gradient rather than a flat color.
     */
    public function isGradient(): bool;

    /**
     * Corner radius token: none, sm, md, lg, xl, 2xl, or full.
     */
    public function rounded(): string;

    /**
     * Shadow depth token: none, sm, md, lg, or xl.
     */
    public function shadow(): string;
}
