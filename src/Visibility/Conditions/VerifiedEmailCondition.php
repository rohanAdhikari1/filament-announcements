<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Visibility\Conditions;

use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityConditionContract;
use Rohanadhikari\FilamentAnnouncements\Data\VisibilityConditionRule;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Duck-types against Laravel's own MustVerifyEmail convention
 * (hasVerifiedEmail()) rather than requiring a specific contract, so it
 * works whether or not the host app's User model actually implements
 * MustVerifyEmail.
 */
final class VerifiedEmailCondition implements VisibilityConditionContract
{
    public function passes(
        VisibilityConditionRule $rule,
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
    ): bool {
        if (! is_object($recipient)) {
            return false;
        }

        if (method_exists($recipient, 'hasVerifiedEmail')) {
            return (bool) $recipient->hasVerifiedEmail();
        }

        return ($recipient->email_verified_at ?? null) !== null;
    }
}
