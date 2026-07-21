<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Enums\DisplayType;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

/**
 * Every display driver (Banner, Toast, Modal, ...) implements this contract.
 * A driver is pure metadata/wiring — it declares where and how an
 * announcement is rendered, but does not render anything itself. The
 * actual rendering (Blade views, Livewire components) is a later phase.
 */
interface DisplayDriverContract
{
    /**
     * The unique registry key this driver resolves under (matches a
     * Driver enum value, e.g. 'banner').
     */
    public function key(): string;

    /**
     * The rendering-behavior category this driver belongs to.
     */
    public function displayType(): DisplayType;

    /**
     * The Blade view name this driver renders through, e.g.
     * 'filament-announcements::drivers.banner'.
     */
    public function view(): string;

    /**
     * The fully-qualified class-string of the Livewire (or Filament
     * Widget) component this driver mounts, if any.
     *
     * @return class-string|null
     */
    public function component(): ?string;

    /**
     * Whether more than one announcement using this driver may be
     * displayed at the same time (e.g. banners stack; a modal does not).
     */
    public function supportsMultiple(): bool;

    /**
     * The appearance preset applied when an announcement using this
     * driver does not specify its own theme.
     */
    public function defaultTheme(): Theme;
}
