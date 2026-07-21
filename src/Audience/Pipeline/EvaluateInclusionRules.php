<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Pipeline;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Managers\AudienceResolverManager;

final class EvaluateInclusionRules
{
    public function __construct(
        private readonly AudienceResolverManager $strategies,
    ) {}

    public function handle(AudienceResolutionContext $context, Closure $next): AudienceResolutionContext
    {
        $inclusionRules = $context->inclusionRules();

        if ($inclusionRules === []) {
            // Only exclusion rules existed, and EvaluateExclusionRules
            // already would have short-circuited if one matched — so
            // reaching here with no inclusion rules means "everyone not
            // excluded" matches.
            $context->matched = true;

            return $next($context);
        }

        foreach ($inclusionRules as $rule) {
            $strategy = $this->strategies->strategyFor($rule->targetType);

            if ($strategy->matches($rule, $context->recipient, $context->context)) {
                $context->matched = true;

                return $next($context);
            }
        }

        $context->matched = false;

        return $next($context);
    }
}
