<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Visibility\Conditions;

use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityConditionContract;
use Rohanadhikari\FilamentAnnouncements\Data\VisibilityConditionRule;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class AuthenticatedCondition implements VisibilityConditionContract
{
    public function passes(
        VisibilityConditionRule $rule,
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
    ): bool {
        return is_object($recipient);
    }
}
