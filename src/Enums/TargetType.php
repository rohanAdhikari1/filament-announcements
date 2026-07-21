<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Enums;

use Filament\Support\Contracts\HasLabel;

enum TargetType: string implements HasLabel
{
    case User = 'user';
    case Role = 'role';
    case Permission = 'permission';
    case Tenant = 'tenant';
    case Panel = 'panel';
    case Team = 'team';
    case Organization = 'organization';
    case FeatureFlag = 'feature_flag';
    case Environment = 'environment';
    case Locale = 'locale';
    case Country = 'country';
    case Timezone = 'timezone';
    case Callback = 'callback';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::User => 'User',
            self::Role => 'Role',
            self::Permission => 'Permission',
            self::Tenant => 'Tenant',
            self::Panel => 'Panel',
            self::Team => 'Team',
            self::Organization => 'Organization',
            self::FeatureFlag => 'Feature Flag',
            self::Environment => 'Environment',
            self::Locale => 'Locale',
            self::Country => 'Country',
            self::Timezone => 'Timezone',
            self::Callback => 'Custom Callback',
        };
    }
}
