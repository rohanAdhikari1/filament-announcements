<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Visibility\Conditions;

use Illuminate\Contracts\Auth\Access\Gate;
use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityConditionContract;
use Rohanadhikari\FilamentAnnouncements\Data\VisibilityConditionRule;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class GateCondition implements VisibilityConditionContract
{
    public function __construct(
        private readonly Gate $gate,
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

        return $this->gate->forUser($recipient)->allows($rule->value, $announcement);
    }
}
