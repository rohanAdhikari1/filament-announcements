<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Pipeline;

use Closure;

final class ShortCircuitWhenNoRules
{
    public function handle(AudienceResolutionContext $context, Closure $next): AudienceResolutionContext
    {
        if ($context->rules === []) {
            $context->matched = true;

            // Short-circuit: do not call $next(), an empty rule set means
            // everyone matches and no further evaluation is needed.
            return $context;
        }

        return $next($context);
    }
}
