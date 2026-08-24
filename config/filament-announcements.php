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
    | Assets
    |--------------------------------------------------------------------------
    |
    | This package ships one prebuilt, dependency-free CSS file
    | (resources/dist/filament-announcements.css — plain CSS, no
    | Tailwind @apply/build step, so it works regardless of whether your
    | app's Tailwind config scans this package's vendor blade files).
    |
    | With `auto_css` true (the default), it's registered via
    | FilamentAsset and auto-injected into every panel this plugin is
    | on — nothing else to do. Set it false if you'd rather @import the
    | same file into your own custom panel theme.css instead (avoids
    | loading it twice). Either way, run `php artisan filament:assets`
    | after installing/upgrading so Filament copies the file into
    | public/.
    |
    */

    'assets' => [
        'auto_css' => true,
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
    | Render Positions
    |--------------------------------------------------------------------------
    |
    | Additional/overriding render-position bindings, keyed by position
    | key (a class-string resolved through the container, or a Closure
    | returning a RenderPositionContract), resolved through
    | RenderPositionManager — the same "class, like middleware" pattern
    | as `drivers`/`themes`/`audience.strategies` above. Register a
    | brand-new zone this way, or override a built-in key (top_of_page,
    | top_of_content, content_footer, page_footer, navbar_header,
    | navbar_footer, sidebar, overlay) to relocate it to a different
    | Filament\View\PanelsRenderHook.
    |
    */

    'render_positions' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Banner-family Positions
    |--------------------------------------------------------------------------
    |
    | Which of the 6 "ambient content" zones AnnouncementsPlugin::boot()
    | mounts a render hook for, keyed by RenderPositionManager key. Only
    | declare the keys you want to disable (set to false); anything left
    | out defaults to enabled.
    |
    | 'positions' => [
    |     'content_footer' => false,
    | ],
    |
    */

    'positions' => [
        //
    ],

    /*
    |--------------------------------------------------------------------------
    | Changelog / "What's New"
    |--------------------------------------------------------------------------
    |
    | This package never renders changelog/release-note content itself —
    | the topbar "What's New" bell is a plain link to `url` (your own
    | changelog page, docs site, etc.), badged with the count of visible
    | announcements whose `type` is one of `types` below that this
    | recipient hasn't read yet. Leave `url` null to hide the bell
    | entirely.
    |
    */

    'changelog' => [
        'url' => null,
        'types' => ['changelog', 'release_notes'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Dismiss Bypass
    |--------------------------------------------------------------------------
    |
    | The sole escape hatch for a non-dismissible announcement: a shared
    | secret passed as a query parameter (?{dismiss_bypass_param}=...).
    | Disabled by default — leave `dismiss_bypass_secret` null/empty and
    | no value will ever satisfy DismissBypass::isActive(). Set it via
    | FILAMENT_ANNOUNCEMENTS_BYPASS_SECRET to give support/admins a way
    | to close a strictly non-dismissible announcement that has no
    | configured action.
    |
    */

    'dismiss_bypass_secret' => env('FILAMENT_ANNOUNCEMENTS_BYPASS_SECRET'),
    'dismiss_bypass_param' => 'fa_bypass',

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
