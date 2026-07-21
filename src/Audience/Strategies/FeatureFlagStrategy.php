<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

final class FeatureFlagStrategy implements TargetStrategyContract
{
    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool
    {
        if ($rule->targetValue === null) {
            return false;
        }

        if (class_exists(\Laravel\Pennant\Feature::class)) {
            /** @phpstan-ignore-next-line staticMethod.notFound (only reachable when Pennant is actually installed) */
            return (bool) \Laravel\Pennant\Feature::for($recipient)->active($rule->targetValue);
        }

        if (is_object($recipient) && method_exists($recipient, 'hasFeature')) {
            return (bool) $recipient->hasFeature($rule->targetValue);
        }

        return false;
    }
}
