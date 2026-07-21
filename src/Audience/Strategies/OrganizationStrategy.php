<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Rohanadhikari\FilamentAnnouncements\Audience\Strategies\Concerns\AbstractMembershipStrategy;

final class OrganizationStrategy extends AbstractMembershipStrategy
{
    protected function currentIdAttribute(): string
    {
        return 'current_organization_id';
    }

    protected function collectionAttribute(): string
    {
        return 'organizations';
    }
}
