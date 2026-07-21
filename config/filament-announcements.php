<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Defaults
    |--------------------------------------------------------------------------
    |
    | Fallback values applied to any announcement that does not explicitly
    | override them via the fluent builder.
    |
    */

    'defaults' => [
        'driver' => 'banner',
        'theme' => 'default',
        'priority' => 'medium',
        'type' => 'announcement',
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    |
    | Controls how resolved, per-recipient announcement collections are
    | cached. Set "store" to null to use the application's default cache
    | store. Tag-based invalidation is used automatically when the
    | configured store supports it.
    |
    */

    'cache' => [
        'enabled' => true,
        'store' => null,
        'ttl' => 300,
        'prefix' => 'filament-announcements',
    ],

    /*
    |--------------------------------------------------------------------------
    | Routes
    |--------------------------------------------------------------------------
    |
    | Configuration for the package's own route group, used for public,
    | signed tracking and dismissal endpoints.
    |
    */

    'routes' => [
        'enabled' => true,
        'prefix' => 'filament-announcements',
        'middleware' => ['web'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Model Overrides
    |--------------------------------------------------------------------------
    |
    | Swap any of the package's Eloquent models for your own, as long as
    | your replacement extends the original.
    |
    */

    'models' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Macros
    |--------------------------------------------------------------------------
    |
    | Class-string callables resolved and registered against the relevant
    | Macroable classes (e.g. the AnnouncementBuilder) on boot.
    |
    */

    'macros' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Drivers
    |--------------------------------------------------------------------------
    |
    | Additional display driver bindings, keyed by driver name, resolved
    | through the DriverManager.
    |
    */

    'drivers' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Themes
    |--------------------------------------------------------------------------
    |
    | Additional theme bindings, keyed by theme name (a class-string
    | resolved through the container, or a Closure), resolved through the
    | ThemeManager. The default theme is set under `defaults.theme` above.
    |
    */

    'themes' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Theme Discovery
    |--------------------------------------------------------------------------
    |
    | When enabled, ThemeDiscovery scans each of `paths` for classes
    | implementing ThemeContract under the given `namespace` and registers
    | them automatically, so a developer can drop a new theme class into a
    | folder instead of calling ThemeManager::extend() by hand.
    |
    */

    'theme_discovery' => [
        'enabled' => false,
        'paths' => [
            app_path('FilamentAnnouncements/Themes'),
        ],
        'namespace' => 'App\\FilamentAnnouncements\\Themes',
    ],

    /*
    |--------------------------------------------------------------------------
    | Audience
    |--------------------------------------------------------------------------
    |
    | Additional/overriding target-type strategy bindings, keyed by target
    | type (a class-string resolved through the container, or a Closure),
    | resolved through the AudienceResolverManager.
    |
    */

    'audience' => [
        'strategies' => [
            //
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Visibility
    |--------------------------------------------------------------------------
    |
    | Additional/overriding visibility condition bindings, keyed by
    | condition type (a class-string resolved through the container, or a
    | Closure), resolved through the VisibilityConditionManager.
    |
    */

    'visibility' => [
        'conditions' => [
            //
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Render Pipeline
    |--------------------------------------------------------------------------
    |
    | The ordered list of pipes AnnouncementRenderPipeline sends each
    | request through. Override this to reorder, remove, or insert your
    | own pipe (each just needs a handle($context, $next) method) without
    | touching the pipeline class itself. Leave unset to use the built-in
    | default order.
    |
    */

    'pipeline' => [
        'pipes' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Conditions
    |--------------------------------------------------------------------------
    |
    | Additional reusable visibility condition bindings, keyed by condition
    | name, resolved through the ConditionManager.
    |
    */

    'conditions' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Actions
    |--------------------------------------------------------------------------
    |
    | Additional announcement action-type bindings, keyed by action type,
    | resolved through the ActionManager.
    |
    */

    'actions' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Channels
    |--------------------------------------------------------------------------
    |
    | Additional delivery channel bindings, keyed by channel name, resolved
    | through the ChannelManager.
    |
    */

    'channels' => [
        // Additional/overriding channel bindings, keyed by channel name
        // (a class-string resolved through the container, or a Closure),
        // resolved through the ChannelManager.
        'register' => [
            //
        ],
        'slack_webhook_url' => env('FILAMENT_ANNOUNCEMENTS_SLACK_WEBHOOK_URL'),
        'webhook_url' => env('FILAMENT_ANNOUNCEMENTS_WEBHOOK_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Scheduler
    |--------------------------------------------------------------------------
    |
    | Toggles for the package's scheduled console commands.
    |
    */

    'scheduler' => [
        'publish_scheduled' => true,
        'expire_due' => true,
        'prune_analytics_after_days' => 90,

        // How often the publish/expire commands run when Cron
        // integration registers them on the host app's schedule.
        'frequency' => 'everyMinute',

        // Row count per chunk when querying due announcements, so a huge
        // batch never has to be pulled into memory all at once.
        'chunk_size' => 200,
    ],

];
