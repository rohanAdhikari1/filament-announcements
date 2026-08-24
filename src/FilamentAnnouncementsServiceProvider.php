<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements;

use Closure;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Contracts\Container\Container;
use Illuminate\Contracts\Events\Dispatcher as EventDispatcher;
use Livewire\Livewire;
use Rohanadhikari\FilamentAnnouncements\Audience\AudienceResolver;
use Rohanadhikari\FilamentAnnouncements\Audience\Strategies\DefaultStrategies;
use Rohanadhikari\FilamentAnnouncements\Console\Commands\ExpireAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Console\Commands\PublishScheduledAnnouncements;
use Rohanadhikari\FilamentAnnouncements\Contracts\AudienceResolverContract;
use Rohanadhikari\FilamentAnnouncements\Contracts\RecurrenceCalculatorContract;
use Rohanadhikari\FilamentAnnouncements\Contracts\RenderPipelineContract;
use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityResolverContract;
use Rohanadhikari\FilamentAnnouncements\Drivers\DefaultDrivers;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementAccepted;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementClicked;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementCreated;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementDeleted;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementDismissed;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementExpired;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementPublished;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementRead;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementRejected;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementSeen;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementUpdated;
use Rohanadhikari\FilamentAnnouncements\Listeners\FlushAnnouncementCache;
use Rohanadhikari\FilamentAnnouncements\Listeners\LogAnnouncementCreated;
use Rohanadhikari\FilamentAnnouncements\Listeners\LogAnnouncementDeleted;
use Rohanadhikari\FilamentAnnouncements\Listeners\LogAnnouncementExpired;
use Rohanadhikari\FilamentAnnouncements\Listeners\LogAnnouncementPublished;
use Rohanadhikari\FilamentAnnouncements\Listeners\LogAnnouncementUpdated;
use Rohanadhikari\FilamentAnnouncements\Listeners\RecordAnnouncementAcceptance;
use Rohanadhikari\FilamentAnnouncements\Listeners\RecordAnnouncementClick;
use Rohanadhikari\FilamentAnnouncements\Listeners\RecordAnnouncementDismissal;
use Rohanadhikari\FilamentAnnouncements\Listeners\RecordAnnouncementRead;
use Rohanadhikari\FilamentAnnouncements\Listeners\RecordAnnouncementRejection;
use Rohanadhikari\FilamentAnnouncements\Listeners\RecordAnnouncementView;
use Rohanadhikari\FilamentAnnouncements\Managers\ActionManager;
use Rohanadhikari\FilamentAnnouncements\Managers\AudienceResolverManager;
use Rohanadhikari\FilamentAnnouncements\Managers\DriverManager;
use Rohanadhikari\FilamentAnnouncements\Managers\DriverRegistry;
use Rohanadhikari\FilamentAnnouncements\Managers\DriverResolver;
use Rohanadhikari\FilamentAnnouncements\Managers\RenderPositionManager;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeManager;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeRegistry;
use Rohanadhikari\FilamentAnnouncements\Managers\ThemeRenderer;
use Rohanadhikari\FilamentAnnouncements\Managers\VisibilityConditionManager;
use Rohanadhikari\FilamentAnnouncements\Pipeline\AnnouncementRenderPipeline;
use Rohanadhikari\FilamentAnnouncements\RenderPositions\DefaultRenderPositions;
use Rohanadhikari\FilamentAnnouncements\Repositories\EloquentTrackingRepository;
use Rohanadhikari\FilamentAnnouncements\Scheduling\ExpireScheduler;
use Rohanadhikari\FilamentAnnouncements\Scheduling\PublishScheduler;
use Rohanadhikari\FilamentAnnouncements\Scheduling\RecurrenceCalculator;
use Rohanadhikari\FilamentAnnouncements\Scheduling\ShowStrategyEvaluator;
use Rohanadhikari\FilamentAnnouncements\Services\TrackingService;
use Rohanadhikari\FilamentAnnouncements\Themes\DefaultThemes;
use Rohanadhikari\FilamentAnnouncements\Themes\ThemeDiscovery;
use Rohanadhikari\FilamentAnnouncements\Visibility\Conditions\DefaultConditions;
use Rohanadhikari\FilamentAnnouncements\Visibility\VisibilityResolver;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

final class FilamentAnnouncementsServiceProvider extends PackageServiceProvider
{
    public const string NAME = 'filament-announcements';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(self::NAME)
            ->hasConfigFile()
            ->discoversMigrations()
            ->runsMigrations()
            ->hasViews()
            ->hasTranslations()
            // ->hasAssets()
            // ->hasRoute('web')
            ->hasCommands([
                PublishScheduledAnnouncements::class,
                ExpireAnnouncements::class,
            ]);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(DriverRegistry::class, function (): DriverRegistry {
            $registry = new DriverRegistry;
            DefaultDrivers::register($registry);

            return $registry;
        });

        $this->app->singleton(
            DriverResolver::class,
            fn (Container $app): DriverResolver => new DriverResolver(
                container: $app,
                registry: $app->make(DriverRegistry::class),
            ),
        );

        $this->app->singleton(
            DriverManager::class,
            fn (Container $app): DriverManager => new DriverManager(
                registry: $app->make(DriverRegistry::class),
                resolver: $app->make(DriverResolver::class),
                config: $app->make('config'),
            ),
        );

        $this->app->singleton(ThemeRegistry::class, function (): ThemeRegistry {
            $registry = new ThemeRegistry;

            DefaultThemes::register($registry);

            return $registry;
        });

        $this->app->singleton(
            ThemeManager::class,
            fn (Container $app): ThemeManager => new ThemeManager(
                container: $app,
                registry: $app->make(ThemeRegistry::class),
                config: $app->make('config'),
            ),
        );

        $this->app->singleton(ThemeRenderer::class, static fn (): ThemeRenderer => new ThemeRenderer);

        $this->app->singleton(RenderPositionManager::class, function (Container $app): RenderPositionManager {
            $manager = new RenderPositionManager($app);

            DefaultRenderPositions::register($manager);

            return $manager;
        });

        $this->app->singleton(AudienceResolverManager::class, function (Container $app): AudienceResolverManager {
            $manager = new AudienceResolverManager($app);

            DefaultStrategies::register($manager);

            return $manager;
        });

        $this->app->bind(AudienceResolverContract::class, AudienceResolver::class);

        $this->app->singleton(
            RecurrenceCalculatorContract::class,
            static fn (): RecurrenceCalculator => new RecurrenceCalculator,
        );

        $this->app->singleton(
            PublishScheduler::class,
            fn (Container $app): PublishScheduler => new PublishScheduler(
                chunkSize: (int) $app->make('config')->get('filament-announcements.scheduler.chunk_size', 200),
            ),
        );

        $this->app->singleton(
            ExpireScheduler::class,
            fn (Container $app): ExpireScheduler => new ExpireScheduler(
                chunkSize: (int) $app->make('config')->get('filament-announcements.scheduler.chunk_size', 200),
            ),
        );

        $this->app->singleton(TrackingRepositoryContract::class, EloquentTrackingRepository::class);

        // Not a singleton: TrackingService only holds an events dispatcher
        // reference, so there is no shared state worth caching an instance
        // for, and letting the container build it fresh keeps it trivially
        // swappable per-resolution if a consumer ever needs to.
        $this->app->bind(TrackingService::class);

        $this->app->singleton(VisibilityConditionManager::class, function (Container $app): VisibilityConditionManager {
            $manager = new VisibilityConditionManager($app);

            DefaultConditions::register($manager);

            return $manager;
        });

        $this->app->singleton(VisibilityResolverContract::class, VisibilityResolver::class);

        $this->app->singleton(ShowStrategyEvaluator::class);

        // Deliberately not a singleton, for the same reason as
        // AudienceResolverContract above: it wraps a fresh
        // Illuminate\Pipeline\Pipeline per render() call.
        $this->app->bind(RenderPipelineContract::class, AnnouncementRenderPipeline::class);

        $this->app->singleton(ActionManager::class, fn (Container $app): ActionManager => new ActionManager($app));
    }

    public function packageBooted(): void
    {
        $this->registerConfiguredDrivers();
        $this->registerConfiguredRenderPositions();
        $this->registerConfiguredThemes();
        $this->discoverThemes();
        $this->registerConfiguredStrategies();
        $this->registerConfiguredVisibilityConditions();
        $this->scheduleCommands();
        $this->registerTrackingListeners();
        $this->registerLifecycleListeners();
        $this->registerLivewireComponents();
        $this->registerAssets();
    }

    /**
     * Wires config('filament-announcements.drivers') — reserved since
     * Phase 1 for third-party/custom driver registrations — into the
     * DriverManager once it exists.
     */
    private function registerConfiguredDrivers(): void
    {
        /** @var DriverManager $manager */
        $manager = $this->app->make(DriverManager::class);

        /** @var array<string, Closure|class-string> $customDrivers */
        $customDrivers = $this->app->make('config')->get('filament-announcements.drivers', []);

        foreach ($customDrivers as $key => $resolver) {
            $manager->extend(
                $key,
                $resolver instanceof Closure ? $resolver : fn (Container $app) => $app->make($resolver),
            );
        }
    }

    /**
     * Wires config('filament-announcements.render_positions') into the
     * RenderPositionManager, the same way registerConfiguredDrivers()
     * does for drivers.
     */
    private function registerConfiguredRenderPositions(): void
    {
        /** @var RenderPositionManager $manager */
        $manager = $this->app->make(RenderPositionManager::class);

        /** @var array<string, Closure|class-string> $customPositions */
        $customPositions = $this->app->make('config')->get('filament-announcements.render_positions', []);

        foreach ($customPositions as $key => $resolver) {
            $manager->extend(
                $key,
                $resolver instanceof Closure ? $resolver : fn (Container $app) => $app->make($resolver),
            );
        }
    }

    /**
     * Wires config('filament-announcements.themes') into the ThemeManager,
     * the same way registerConfiguredDrivers() does for drivers.
     */
    private function registerConfiguredThemes(): void
    {
        /** @var ThemeManager $manager */
        $manager = $this->app->make(ThemeManager::class);

        /** @var array<string, Closure|class-string> $customThemes */
        $customThemes = $this->app->make('config')->get('filament-announcements.themes', []);

        foreach ($customThemes as $key => $resolver) {
            $manager->extend(
                $key,
                $resolver instanceof Closure ? $resolver : fn (Container $app) => $app->make($resolver),
            );
        }
    }

    /**
     * Runs ThemeDiscovery against config('filament-announcements.theme_discovery')
     * when enabled.
     */
    private function discoverThemes(): void
    {
        /** @var array{enabled?: bool, paths?: array<int, string>, namespace?: string} $discovery */
        $discovery = $this->app->make('config')->get('filament-announcements.theme_discovery', []);

        if (!($discovery['enabled'] ?? false)) {
            return;
        }

        /** @var ThemeRegistry $registry */
        $registry = $this->app->make(ThemeRegistry::class);

        (new ThemeDiscovery($registry))->discover(
            paths: $discovery['paths'] ?? [],
            namespace: $discovery['namespace'] ?? '',
        );
    }

    /**
     * Wires config('filament-announcements.audience.strategies') into the
     * AudienceResolverManager, the same way registerConfiguredDrivers()
     * does for drivers.
     */
    private function registerConfiguredStrategies(): void
    {
        /** @var AudienceResolverManager $manager */
        $manager = $this->app->make(AudienceResolverManager::class);

        /** @var array<string, Closure|class-string> $customStrategies */
        $customStrategies = $this->app->make('config')->get('filament-announcements.audience.strategies', []);

        foreach ($customStrategies as $key => $resolver) {
            $manager->extend(
                $key,
                $resolver instanceof Closure ? $resolver : fn (Container $app) => $app->make($resolver),
            );
        }
    }

    /**
     * Wires config('filament-announcements.visibility.conditions') into
     * the VisibilityConditionManager, the same way registerConfiguredStrategies()
     * does for audience strategies.
     */
    private function registerConfiguredVisibilityConditions(): void
    {
        /** @var VisibilityConditionManager $manager */
        $manager = $this->app->make(VisibilityConditionManager::class);

        /** @var array<string, Closure|class-string> $customConditions */
        $customConditions = $this->app->make('config')->get('filament-announcements.visibility.conditions', []);

        foreach ($customConditions as $key => $resolver) {
            $manager->extend(
                $key,
                $resolver instanceof Closure ? $resolver : fn (Container $app) => $app->make($resolver),
            );
        }
    }

    /**
     * Cron integration: registers the publish/expire commands on the host
     * application's own schedule (the same Schedule instance driving its
     * `php artisan schedule:run`), so no separate cron entry is needed.
     * Deferred to the app's booted() hook per Laravel's own package
     * development docs, since the Schedule singleton isn't guaranteed to
     * be ready yet inside a package's own boot().
     */
    private function scheduleCommands(): void
    {
        if (!$this->app->runningInConsole()) {
            return;
        }

        $this->app->booted(function (): void {
            /** @var ConfigRepository $config */
            $config = $this->app->make('config');

            /** @var Schedule $schedule */
            $schedule = $this->app->make(Schedule::class);

            $frequency = (string) $config->get('filament-announcements.scheduler.frequency', 'everyMinute');

            if ($config->get('filament-announcements.scheduler.publish_scheduled', true)) {
                $schedule->command(PublishScheduledAnnouncements::class)->{$frequency}();
            }

            if ($config->get('filament-announcements.scheduler.expire_due', true)) {
                $schedule->command(ExpireAnnouncements::class)->{$frequency}();
            }
        });
    }

    /**
     * Wires each of the six tracking events to its Listener. Each Listener
     * — not this method — actually persists via TrackingRepositoryContract;
     * this is purely the event => listener map.
     */
    private function registerTrackingListeners(): void
    {
        /** @var EventDispatcher $events */
        $events = $this->app->make('events');

        $events->listen(AnnouncementSeen::class, RecordAnnouncementView::class);
        $events->listen(AnnouncementRead::class, RecordAnnouncementRead::class);
        $events->listen(AnnouncementDismissed::class, RecordAnnouncementDismissal::class);
        $events->listen(AnnouncementClicked::class, RecordAnnouncementClick::class);
        $events->listen(AnnouncementAccepted::class, RecordAnnouncementAcceptance::class);
        $events->listen(AnnouncementRejected::class, RecordAnnouncementRejection::class);
    }

    /**
     * Wires the five lifecycle events (Created/Published/Expired/Deleted/
     * Updated) to their audit-log Listeners. Viewed/Read/Dismissed/Clicked
     * are deliberately not duplicated here — they already exist as
     * AnnouncementSeen/Read/Dismissed/Clicked from the tracking phase,
     * with their own Listeners persisting to their own tables.
     */
    private function registerLifecycleListeners(): void
    {
        /** @var EventDispatcher $events */
        $events = $this->app->make('events');

        $events->listen(AnnouncementCreated::class, LogAnnouncementCreated::class);
        $events->listen(AnnouncementPublished::class, LogAnnouncementPublished::class);
        $events->listen(AnnouncementExpired::class, LogAnnouncementExpired::class);
        $events->listen(AnnouncementDeleted::class, LogAnnouncementDeleted::class);
        $events->listen(AnnouncementUpdated::class, LogAnnouncementUpdated::class);

        $events->listen(AnnouncementCreated::class, FlushAnnouncementCache::class);
        $events->listen(AnnouncementPublished::class, FlushAnnouncementCache::class);
        $events->listen(AnnouncementExpired::class, FlushAnnouncementCache::class);
        $events->listen(AnnouncementDeleted::class, FlushAnnouncementCache::class);
        $events->listen(AnnouncementUpdated::class, FlushAnnouncementCache::class);
    }

    /**
     * Registers this package's Livewire components under the
     * `filament-announcements::` tag namespace (e.g.
     * `<livewire:filament-announcements::announcement-modal />`) as
     * genuine Livewire 4 multi-file components — a `viewPath`-only
     * registration, deliberately without `classNamespace`/`classPath`:
     * passing those would make Finder::resolveClassComponentClassName()
     * short-circuit *before* MFC folder discovery ever runs (it checks
     * classNamespaces[$namespace] first and returns unconditionally once
     * a namespace prefix is present), so a plain, autoloaded PSR-4 class
     * would silently take priority over the sibling `{name}/{name}.php`
     * anonymous-class file every time. Each component now lives entirely
     * under resources/views/livewire/{name}/{name}.php +
     * {name}/{name}.blade.php — there is no more src/Livewire/*.php.
     */
    private function registerLivewireComponents(): void
    {
        Livewire::addNamespace(
            namespace: self::NAME,
            viewPath: __DIR__ . '/../resources/views/livewire',
        );
    }

    /**
     * Registers the package's prebuilt, dependency-free CSS (see
     * resources/dist/filament-announcements.css) so every surface is
     * styled with zero consumer setup — no need for the host app's
     * Tailwind config to scan this package's vendor blade files (which
     * almost nothing does by default, silently leaving the UI
     * unstyled). Skippable via
     * config('filament-announcements.assets.auto_css', true) for an app
     * that would rather @import the same published file into its own
     * custom panel theme instead.
     */
    private function registerAssets(): void
    {
        if (!$this->app->make('config')->get('filament-announcements.assets.auto_css', true)) {
            return;
        }

        FilamentAsset::register([
            Css::make('filament-announcements-styles', __DIR__ . '/../resources/dist/filament-announcements.css'),
        ], package: self::NAME);
    }
}
