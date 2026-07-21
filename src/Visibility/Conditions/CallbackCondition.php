<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Visibility\Conditions;

use Illuminate\Contracts\Container\Container;
use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityConditionContract;
use Rohanadhikari\FilamentAnnouncements\Data\VisibilityConditionRule;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class CallbackCondition implements VisibilityConditionContract
{
    public function __construct(
        private readonly Container $container,
    ) {}

    public function passes(
        VisibilityConditionRule $rule,
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
    ): bool {
        if ($rule->value === null) {
            return false;
        }

        return (bool) $this->container->call($rule->value, [
            'announcement' => $announcement,
            'recipient' => $recipient,
            'context' => $context,
        ]);
    }
}
