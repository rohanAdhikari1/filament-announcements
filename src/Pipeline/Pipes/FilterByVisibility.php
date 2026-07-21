<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityResolverContract;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Pipeline\RenderContext;

final class FilterByVisibility
{
    public function __construct(
        private readonly VisibilityResolverContract $visibilityResolver,
    ) {}

    public function handle(RenderContext $context, Closure $next): RenderContext
    {
        $context->candidates = $context->candidates
            ->filter(fn (Announcement $announcement): bool => $this->visibilityResolver->resolve(
                $announcement,
                $context->recipient,
                $context->context,
            ))
            ->values();

        return $next($context);
    }
}
