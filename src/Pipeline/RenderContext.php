<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Pipeline;

use Illuminate\Support\Collection;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedTheme;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Same design choice as AudienceResolutionContext from the audience
 * resolver phase: a short-lived, single-use working scratchpad each pipe
 * updates in place, not an immutable value object.
 */
final class RenderContext
{
    /**
     * @param  array<string, mixed>  $context
     * @param  Collection<int, Announcement>  $candidates
     * @param  array<int, RenderedTheme>  $themes
     * @param  Collection<int, RenderedAnnouncement>|null  $rendered
     * @param  array<string, Collection<int, RenderedAnnouncement>>  $grouped
     */
    public function __construct(
        public readonly mixed $recipient,
        public readonly array $context,
        public Collection $candidates,
        public array $themes = [],
        public ?Collection $rendered = null,
        public array $grouped = [],
    ) {}
}
