<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Contracts\AudienceResolverContract;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Pipeline\RenderContext;

final class FilterByAudience
{
    public function __construct(
        private readonly AudienceResolverContract $audienceResolver,
    ) {}

    public function handle(RenderContext $context, Closure $next): RenderContext
    {
        $context->candidates = $context->candidates
            ->filter(fn (Announcement $announcement): bool => $this->audienceResolver->resolve(
                $announcement->audienceRules(),
                $context->recipient,
                $context->context,
            ))
            ->values();

        return $next($context);
    }
}
