# Filament Announcements

An advanced, extensible Announcement & Communication Center for the Filament v5 ecosystem — Livewire-powered display drivers (Banner, Sidebar, Modal, Toast, Floating Card, Notification Bell, Dashboard Card/Widget, Feed, Timeline) rendering across an extensible, class-based grid of panel positions (top of page, top of content, content footer, page footer, navbar header, navbar footer, sidebar, overlay), a topbar "What's New" link (badged, not rendered — this package never hosts changelog content, only links to wherever yours lives), a fluent immutable builder that can persist itself (`->save()`), class/string-based audience targeting ("middleware-style" — no fixed enum, no relational table), scheduling with recurrence, a full render pipeline, and a plain `AnnouncementNotification` you hand to `$recipient->notify()` yourself.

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
php artisan filament:assets
```

The last step copies this package's prebuilt CSS into `public/` so
Filament can serve it — see **Styling** below.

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
    ->save();
```

`save()` persists the announcement (via `CreateAnnouncementAction`) and returns the created `Announcement` — it's created in `Draft` status, the same as the admin form, so publish it explicitly (`$announcement->update(['status' => Status::Published])`, or the Filament resource's Publish action) when it's ready to go live. Prefer `build()` instead when you just want the immutable `AnnouncementData` DTO without touching the database — e.g. to hand off to your own Action/Repository layer. Two `AnnouncementData` fields have no database column and are rejected by `save()` with a clear exception if set to anything other than their default: `visible()` with a `Closure` (register a named condition via `VisibilityConditionManager` instead), and `visible(false)`. Recurrence (`meta['recurrence']`, consumed by `RecurrenceCalculator`) isn't yet reachable from the Builder — set it via `meta` directly or the admin form.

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
| Render positions | `RenderPositionContract` | `RenderPositionManager` |
| Themes | `ThemeContract` | `ThemeManager` |
| Custom action handlers | `ActionHandlerContract` | `ActionManager` |

Audience rules live directly on each announcement (`audience` JSON column — `{type, value, id, exclude}` tuples), not a relational table, resolved by `type` through `AudienceResolverManager` — the same "class target, like middleware" mechanism you extend to add a wholly custom target type.

New to this codebase and want to modify something? See [`ARCHITECTURE.md`](ARCHITECTURE.md) — it traces exactly how an announcement gets from a database row to a rendered page, maps every directory, and has a task-oriented "I want to..." cookbook for the most common changes.

## Components

Every Livewire component in this package is a genuine Livewire 4
**multi-file component** — there is no `src/Livewire/` anymore. Each one
lives entirely under `resources/views/livewire/{name}/`:

```
resources/views/livewire/announcement-modal/
    announcement-modal.php          <- an anonymous class (`new class extends Component {...}`)
    announcement-modal.blade.php    <- its view
```

Because the class is anonymous, there is no `AnnouncementModal::class`
anywhere in the codebase — components are referenced by their Livewire
tag name instead, both in Blade (`<livewire:filament-announcements::announcement-modal />`,
unchanged either way) and in PHP/tests (`Livewire::test('filament-announcements::announcement-modal')`,
and `DisplayDriverContract::component()` returns that same string, not a
class-string). Registration is a plain `viewPath` namespace
(`Livewire::addNamespace('filament-announcements', viewPath: ...)`) —
deliberately *not* combined with a `classNamespace`/`classPath`, since
Livewire's Finder checks class-based resolution first and would
short-circuit before ever reaching multi-file-component discovery
otherwise.

If you need to add your own component to this package's namespace, drop
a `{name}/{name}.php` + `{name}/{name}.blade.php` pair into
`resources/views/livewire/` following the same shape.

## Styling

This package ships one prebuilt, dependency-free CSS file —
`resources/dist/filament-announcements.css` — deliberately plain CSS,
not Tailwind `@apply` output. Every Livewire view previously carried its
layout/spacing as inline Tailwind utility classes, which only actually
renders correctly if your app's Tailwind `content` config also globs
this package's vendor blade files — something almost nobody sets up, so
the UI would silently render unstyled. Plain CSS has no such dependency.

**Zero-config (default):** the file auto-loads in every panel this
plugin is on via `FilamentAsset::register()`. Just run
`php artisan filament:assets` after installing/upgrading so Filament
copies it into `public/`.

**Custom panel theme:** if you compile your own `theme.css` via
Vite/Tailwind, `@import` the same file into it instead, and disable
auto-loading so it isn't loaded twice:

```css
/* resources/css/filament/admin/theme.css */
@import '../../../../vendor/rohanadhikari/filament-announcements/resources/dist/filament-announcements.css';
```

```php
// config/filament-announcements.php
'assets' => ['auto_css' => false],
```

Per-announcement accent colors still come from the Theme system
(`ThemeContract`/`ThemeManager`, real Tailwind utility classes computed
at render time) — that part is unaffected by any of this, since it's
dynamic per-announcement, not something a static CSS file can express.

## Customization

Publish views, translations, and config:

```bash
php artisan vendor:publish --tag=filament-announcements-views
php artisan vendor:publish --tag=filament-announcements-translations
php artisan vendor:publish --tag=filament-announcements-config
```

Register a custom driver, theme, condition, or audience strategy from your own `AppServiceProvider`:

```php
app(DriverManager::class)->extend('custom-driver', fn () => new MyCustomDriver());
app(RenderPositionManager::class)->extend('above-footer-banner', fn () => new SimpleRenderPosition(
    'above-footer-banner', PanelsRenderHook::CONTENT_END, 'Above Footer Banner',
));
app(ThemeManager::class)->extend('brand', fn () => new BrandTheme());
app(AudienceResolverManager::class)->extend('subscription-tier', fn () => new SubscriptionTierStrategy());
app(VisibilityConditionManager::class)->extend('subscription', fn () => new SubscriptionCondition());
```

Or via config (`config/filament-announcements.php`), which every manager reads on boot — `drivers`, `render_positions`, `themes`, `audience.strategies`, `visibility.conditions`.

## Builder API

The full fluent surface: identity (`title`, `description`, `content`, `slug`), type shortcuts (`announcement()`, `notice()`, `alert()`, `security()`, `changelog()`, `releaseNotes()`, ...), priority shortcuts (`critical()`, `high()`, ...), driver shortcuts (`banner()`, `sidebar()`, `modal()`, `toast()`, `floatingCard()`, `notificationBell()`, `dashboardCard()`, `widget()`, `feed()`, `timeline()`), appearance (`theme()`, `layout()`, `animation()`, `position()` — a `RenderPositionManager` key, only meaningful for `banner()`, `color()`, `icon()`), scheduling (`schedule()`, `recurring` via `meta`), audience (`roles()`, `users()`, `tenants()`, `custom($type, $values)`, `audience()`, `exclude()`), visibility (`visible()`), actions (`actions()`), tracking (`trackReads()`, `analytics()`), and persistence (`build()` for the DTO, `save()` to persist). The builder is `Macroable` — extend it from your own package or app without forking:

```php
AnnouncementBuilder::macro('urgent', function () {
    return $this->critical()->sticky()->modal();
});
```

## Extension Guide

- **Macros** — `AnnouncementBuilder::macro(...)`.
- **Custom Drivers** — implement `DisplayDriverContract`, register via `DriverManager::extend()`.
- **Custom Render Positions** — implement `RenderPositionContract` (or use `SimpleRenderPosition`), register via `RenderPositionManager::extend()` — add a wholly new panel zone, or override a built-in key to relocate it to a different `PanelsRenderHook`.
- **Custom Themes** — implement `ThemeContract`, register via `ThemeManager::extend()`, or drop a class into a discovered folder (`theme_discovery` config).
- **Custom Visibility Conditions** — implement `VisibilityConditionContract`, register via `VisibilityConditionManager::extend()`.
- **Custom Audience Strategies** — implement `TargetStrategyContract`, register via `AudienceResolverManager::extend()` — the built-in User/Role/... strategies are just the convenience set; a fully custom target type ("class target, like middleware") needs no migration, since rules live in the `audience` JSON column.
- **Custom Actions** — implement `ActionHandlerContract`, register via `ActionManager::extend()`.
- **Notifications** — `Notifications/AnnouncementNotification.php` is a plain Laravel notification (mail only, out of the box); call `$recipient->notify(new AnnouncementNotification($announcement))` wherever your app decides to send one, or extend the class to add other channels (database, broadcast, Slack, ...) — Laravel's own notification system already handles that, so there's no package-specific channel manager to learn.
- **Render Hooks** — `Rohanadhikari\FilamentAnnouncements\Support\AnnouncementRenderHook` constants, rendered via Filament's `FilamentView::renderHook()`.
- **Dismiss Bypass** — a strictly non-dismissible announcement (`is_dismissible = false`) never shows a close control anywhere, on any driver. The only escape hatch is a shared secret: set `FILAMENT_ANNOUNCEMENTS_BYPASS_SECRET`, then append `?fa_bypass=<secret>` (or your configured `dismiss_bypass_param`) to the URL to reveal close controls for that request.
- **Publishable everything** — views, translations, config, assets.

## Examples

See `tests/Feature` and `tests/Livewire` for real, working usage of the render pipeline, tracking, and Livewire components.

## Contributing

Issues and PRs welcome. Run the test suite with `composer test`, static analysis with `composer analyse`, and formatting with `composer format` before submitting.

## License

MIT.
