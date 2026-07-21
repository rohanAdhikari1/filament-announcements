<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Illuminate\Support\Collection;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedAnnouncement;

/**
 * The one entry point that ties together every resolver/manager built
 * across the whole package: Announcement -> Audience -> Visibility ->
 * Scheduler -> Theme -> Display Driver, producing exactly what a Blade
 * component needs and nothing it has to look up itself.
 */
interface RenderPipelineContract
{
    /**
     * @param  array<string, mixed>  $context
     * @return array<string, Collection<int, RenderedAnnouncement>> Keyed by driver key.
     */
    public function render(mixed $recipient, array $context = []): array;
}
