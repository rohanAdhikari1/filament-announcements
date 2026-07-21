<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Illuminate\Contracts\Container\Container;
use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * Resolves the rule's targetValue as a container-callable reference
 * ("Class@method" or an invokable class-string) rather than ever storing
 * or evaluating a raw closure — consistent with never persisting
 * arbitrary executable code to the database.
 */
final class CallbackStrategy implements TargetStrategyContract
{
    public function __construct(
        private readonly Container $container,
    ) {}

    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool
    {
        if ($rule->targetValue === null) {
            return false;
        }

        return (bool) $this->container->call($rule->targetValue, [
            'recipient' => $recipient,
            'context' => $context,
        ]);
    }
}
