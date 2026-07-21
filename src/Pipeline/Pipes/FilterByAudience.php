<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Contracts\AudienceResolverContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;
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
            ->filter(function (Announcement $announcement) use ($context): bool {
                $rules = $announcement->targets->map(
                    fn ($target): AudienceRuleData => new AudienceRuleData(
                        targetType: $target->target_type,
                        targetValue: $target->target_value,
                        targetId: $target->target_id,
                        isExclusion: $target->is_exclusion,
                    ),
                );

                return $this->audienceResolver->resolve($rules, $context->recipient, $context->context);
            })
            ->values();

        return $next($context);
    }
}
