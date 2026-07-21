<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * Uses Laravel's own can(string): bool authorization method — available on
 * any model using the Authorizable trait (Laravel's default User model
 * included) — so this needs no extra package installed.
 */
final class PermissionStrategy implements TargetStrategyContract
{
    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool
    {
        if ($rule->targetValue === null || ! is_object($recipient)) {
            return false;
        }

        if (! method_exists($recipient, 'can')) {
            return false;
        }

        return (bool) $recipient->can($rule->targetValue);
    }
}
