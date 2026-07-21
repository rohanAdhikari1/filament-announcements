<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Rohanadhikari\FilamentAnnouncements\Audience\Strategies\Concerns\AbstractMembershipStrategy;

final class TeamStrategy extends AbstractMembershipStrategy
{
    protected function currentIdAttribute(): string
    {
        return 'current_team_id';
    }

    protected function collectionAttribute(): string
    {
        return 'teams';
    }
}
