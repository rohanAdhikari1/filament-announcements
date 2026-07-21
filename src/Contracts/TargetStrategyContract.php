<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * One implementation per TargetType (User, Role, Permission, ...). Each
 * strategy answers a single question: does this one rule match this one
 * recipient, in this context? The $context array carries out-of-band data
 * a strategy may need but the recipient itself doesn't carry — e.g. the
 * currently active panel or tenant.
 */
interface TargetStrategyContract
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool;
}
