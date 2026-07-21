<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * Given a set of targeting rules and a recipient, determines whether the
 * recipient is part of the audience. Deliberately decoupled from Eloquent
 * (works on plain AudienceRuleData, not the AnnouncementTarget model), so
 * it can be unit-tested and reused with no database involved at all.
 */
interface AudienceResolverContract
{
    /**
     * @param  iterable<int, AudienceRuleData>  $rules
     * @param  array<string, mixed>  $context
     */
    public function resolve(iterable $rules, mixed $recipient, array $context = []): bool;
}
