# Filament Announcements

An advanced, extensible Announcement & Communication Center for the Filament v5 ecosystem — Livewire-powered display drivers (Banner, Toast, Modal, Floating Card, Timeline, Feed, Sidebar, Widget), a fluent immutable builder, audience targeting, scheduling with recurrence, a full render pipeline, and multi-channel notifications (Database, Mail, Broadcast, Slack, Webhook).

## Requirements

- PHP 8.3+
- Laravel 12+
- Filament v5
- Livewire 4

## Installation

```bash
composer require rohanadhikari/filament-announcements
php artisan vendor:publish --tag=filament-announcements-migrations
php artisan migrate
php artisan vendor:publish --tag=filament-announcements-config
```

Register the plugin on a panel:

```php
use Rohanadhikari\FilamentAnnouncements\AnnouncementsPlugin;

public function panel(Panel $panel): Panel
{
    return $panel->plugins([
        AnnouncementsPlugin::make(),
    ]);
}
```

## Quick Start

```php
use Rohanadhikari\FilamentAnnouncements\Builders\AnnouncementBuilder as Announcement;

$data = Announcement::make()
    ->title('v5 is here')
    ->description('Read the release notes.')
    ->releaseNotes()
    ->critical()
    ->banner()
    ->sticky()
    ->dismissible()
    ->roles(['admin', 'editor'])
    ->schedule(fn ($s) => $s->publishAt(now())->expireAt(now()->addWeek()))
    ->actions(fn ($a) => $a->visitUrlAction('View changelog', route('changelog')))
    ->trackReads()
    ->analytics()
    ->build();
```

`build()` returns an immutable `AnnouncementData` DTO. Persisting it into an `Announcement` model is left to your own Action/Repository layer (or the Filament Resource, which handles this for you in the admin panel).

## Architecture

```
Announcement → Audience Resolver → Visibility Resolver → Scheduler → Theme → Display Driver → Blade Component → Browser
```

Every stage is a swappable `Illuminate\Pipeline\Pipeline` pipe, resolved via `Rohanadhikari\FilamentAnnouncements\Contracts\RenderPipelineContract`:

```php
$grouped = app(RenderPipelineContract::class)->render($recipient, $context);
// ['banner' => Collection<RenderedAnnouncement>, 'toast' => ..., ...]
```

Key layers:

| Layer | Contract | Manager |
|---|---|---|
| Audience targeting | `AudienceResolverContract` | `AudienceResolverManager` |
| Visibility conditions | `VisibilityResolverContract` | `VisibilityConditionManager` |
| Display drivers | `DisplayDriverContract` | `DriverManager` |
| Themes | `ThemeContract` | `ThemeManager` |
| Notification channels | `NotificationChannelContract` | `ChannelManager` |
| Custom action handlers | `ActionHandlerContract` | `ActionManager` |

See `ARCHITECTURE.md` (from the original design phase) for the full folder structure, database schema, and class responsibilities.

## Customization

Publish views, translations, and config:

```bash
php artisan vendor:publish --tag=filament-announcements-views
php artisan vendor:publish --tag=filament-announcements-translations
php artisan vendor:publish --tag=filament-announcements-config
```

Register a custom driver, theme, condition, or channel from your own `AppServiceProvider`:

```php
app(DriverManager::class)->extend('custom-driver', fn () => new MyCustomDriver());
app(ThemeManager::class)->extend('brand', fn () => new BrandTheme());
app(VisibilityConditionManager::class)->extend('subscription', fn () => new SubscriptionCondition());
app(ChannelManager::class)->extend('teams', fn () => new TeamsChannel());
```

Or via config (`config/filament-announcements.php`), which every manager reads on boot — `drivers`, `themes`, `audience.strategies`, `visibility.conditions`, `channels.register`.

## Builder API

The full fluent surface: identity (`title`, `description`, `content`, `slug`), type shortcuts (`announcement()`, `notice()`, `alert()`, `security()`, ...), priority shortcuts (`critical()`, `high()`, ...), driver shortcuts (`banner()`, `toast()`, `modal()`, ...), appearance (`theme()`, `color()`, `icon()`), scheduling (`schedule()`, `recurring` via `meta`), audience (`roles()`, `users()`, `tenants()`, `audience()`, `exclude()`), visibility (`visible()`), actions (`actions()`), and tracking (`trackReads()`, `analytics()`). The builder is `Macroable` — extend it from your own package or app without forking:

```php
AnnouncementBuilder::macro('urgent', function () {
    return $this->critical()->sticky()->modal();
});
```

## Extension Guide

- **Macros** — `AnnouncementBuilder::macro(...)`.
- **Custom Drivers** — implement `DisplayDriverContract`, register via `DriverManager::extend()`.
- **Custom Themes** — implement `ThemeContract`, register via `ThemeManager::extend()`, or drop a class into a discovered folder (`theme_discovery` config).
- **Custom Visibility Conditions** — implement `VisibilityConditionContract`, register via `VisibilityConditionManager::extend()`.
- **Custom Audience Strategies** — implement `TargetStrategyContract`, register via `AudienceResolverManager::extend()`.
- **Custom Actions** — implement `ActionHandlerContract`, register via `ActionManager::extend()`.
- **Custom Notification Channels** — implement `NotificationChannelContract`, register via `ChannelManager::extend()`.
- **Render Hooks** — `Rohanadhikari\FilamentAnnouncements\Support\AnnouncementRenderHook` constants, rendered via Filament's `FilamentView::renderHook()`.
- **Publishable everything** — views, translations, config, assets.

## Examples

See `tests/Feature` and `tests/Livewire` for real, working usage of the render pipeline, tracking, and Livewire components.

## Contributing

Issues and PRs welcome. Run the test suite with `composer test`, static analysis with `composer analyse`, and formatting with `composer format` before submitting.

## License

MIT.
