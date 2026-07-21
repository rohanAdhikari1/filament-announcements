<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Pipeline\RenderContext;

final class GroupByDriver
{
    public function handle(RenderContext $context, Closure $next): RenderContext
    {
        $context->grouped = ($context->rendered ?? collect())
            ->groupBy(fn (RenderedAnnouncement $rendered): string => $rendered->driver->key())
            ->all();

        return $next($context);
    }
}
