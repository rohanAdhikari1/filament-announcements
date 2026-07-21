<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * Duck-types against a hasRole(string): bool method — the convention used
 * by spatie/laravel-permission and most role packages — rather than
 * requiring one specifically.
 */
final class RoleStrategy implements TargetStrategyContract
{
    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool
    {
        if ($rule->targetValue === null || ! is_object($recipient)) {
            return false;
        }

        if (! method_exists($recipient, 'hasRole')) {
            return false;
        }

        return (bool) $recipient->hasRole($rule->targetValue);
    }
}
