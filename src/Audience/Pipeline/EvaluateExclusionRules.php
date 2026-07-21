<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Pipeline;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Managers\AudienceResolverManager;

final class EvaluateExclusionRules
{
    public function __construct(
        private readonly AudienceResolverManager $strategies,
    ) {}

    public function handle(AudienceResolutionContext $context, Closure $next): AudienceResolutionContext
    {
        foreach ($context->exclusionRules() as $rule) {
            $strategy = $this->strategies->strategyFor($rule->targetType);

            if ($strategy->matches($rule, $context->recipient, $context->context)) {
                $context->matched = false;

                // Short-circuit: an explicit exclusion always wins, no
                // matter what any inclusion rule says.
                return $context;
            }
        }

        return $next($context);
    }
}
