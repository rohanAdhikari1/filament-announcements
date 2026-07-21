<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Data\VisibilityConditionRule;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

interface VisibilityConditionContract
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function passes(
        VisibilityConditionRule $rule,
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
    ): bool;
}
