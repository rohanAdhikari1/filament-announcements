<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Pipeline\RenderContext;
use Rohanadhikari\FilamentAnnouncements\Scheduling\ShowStrategyEvaluator;

final class FilterBySchedule
{
    public function __construct(
        private readonly ShowStrategyEvaluator $showStrategy,
    ) {}

    public function handle(RenderContext $context, Closure $next): RenderContext
    {
        $context->candidates = $context->candidates
            ->filter(fn (Announcement $announcement): bool => $this->showStrategy->shouldShow(
                $announcement,
                $context->recipient,
                $context->context,
            ))
            ->values();

        return $next($context);
    }
}
