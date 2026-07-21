<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Visibility\Conditions;

use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Contracts\Container\Container;
use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityConditionContract;
use Rohanadhikari\FilamentAnnouncements\Managers\VisibilityConditionManager;

final class DefaultConditions
{
    public static function register(VisibilityConditionManager $manager): void
    {
        $manager->extend('authenticated', static fn (): VisibilityConditionContract => new AuthenticatedCondition());
        $manager->extend('guest', static fn (): VisibilityConditionContract => new GuestCondition());
        $manager->extend('verified_email', static fn (): VisibilityConditionContract => new VerifiedEmailCondition());

        $manager->extend(
            'environment',
            static fn (Container $app): VisibilityConditionContract => new EnvironmentCondition($app->make('config')),
        );

        $manager->extend(
            'gate',
            static fn (Container $app): VisibilityConditionContract => new GateCondition($app->make(Gate::class)),
        );

        $manager->extend(
            'callback',
            static fn (Container $app): VisibilityConditionContract => new CallbackCondition($app),
        );
    }
}
