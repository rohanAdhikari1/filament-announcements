<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Illuminate\Contracts\Container\Container;
use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Enums\TargetType;
use Rohanadhikari\FilamentAnnouncements\Managers\AudienceResolverManager;

final class DefaultStrategies
{
    public static function register(AudienceResolverManager $manager): void
    {
        $manager->extend(TargetType::User, static fn (): TargetStrategyContract => new UserStrategy());
        $manager->extend(TargetType::Role, static fn (): TargetStrategyContract => new RoleStrategy());
        $manager->extend(TargetType::Permission, static fn (): TargetStrategyContract => new PermissionStrategy());
        $manager->extend(TargetType::Team, static fn (): TargetStrategyContract => new TeamStrategy());
        $manager->extend(TargetType::Panel, static fn (): TargetStrategyContract => new PanelStrategy());
        $manager->extend(TargetType::Tenant, static fn (): TargetStrategyContract => new TenantStrategy());
        $manager->extend(TargetType::Organization, static fn (): TargetStrategyContract => new OrganizationStrategy());
        $manager->extend(TargetType::FeatureFlag, static fn (): TargetStrategyContract => new FeatureFlagStrategy());

        $manager->extend(
            TargetType::Environment,
            static fn (Container $app): TargetStrategyContract => new EnvironmentStrategy($app->make('config')),
        );

        $manager->extend(
            TargetType::Callback,
            static fn (Container $app): TargetStrategyContract => new CallbackStrategy($app),
        );
    }
}
