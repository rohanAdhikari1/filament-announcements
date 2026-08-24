# Developer Guide

This is the doc for "I opened this repo, there are 150+ files, I have no idea where anything is or where to start editing." Read **How an announcement reaches the screen** first — everything else in this codebase is a variation on that one flow, so once it clicks, the rest of the folder tree stops being intimidating.

The README is the *user-facing* reference (install steps, config keys, Builder API). This file is the *contributor-facing* map.

## Contents

- [The one-paragraph mental model](#the-one-paragraph-mental-model)
- [How an announcement reaches the screen](#how-an-announcement-reaches-the-screen-the-trace-to-actually-follow)
- [Directory map](#directory-map)
- [Vocabulary](#vocabulary-the-words-youll-see-everywhere)
- [I want to... (cookbook)](#i-want-to-cookbook)
- [Testing](#testing)
- [Known rough edges](#known-rough-edges)

## The one-paragraph mental model

An `Announcement` is a database row (`src/Models/Announcement.php`) with a `driver` (which *visual style* renders it — Banner, Modal, Toast, ...), a `position` (*where* on the page, for Banner-family announcements only), a `type` (Notice, Alert, Changelog, ...), a schedule window, and an `audience` (a JSON array of targeting rules — no relational table). Nothing renders itself: `AnnouncementsPlugin::boot()` registers a Filament render hook per active surface, each hook mounts a small **Livewire component**, that component asks `VisibleAnnouncementsResolver` for "which announcements are visible to *this* recipient right now," and the component's Blade view renders them using CSS classes from one shipped stylesheet. That's the whole system — audience targeting, theming, tracking, and scheduling are all just inputs into that one `VisibleAnnouncementsResolver::resolve()` call and the view that follows it.

## How an announcement reaches the screen (the trace to actually follow)

Concrete example: an admin creates a **Banner** announcement with `position = top_of_content`. Here's every file involved, in order:

1. **It's created.** Either through the admin UI (`src/Filament/Resources/Announcements/Schemas/AnnouncementForm.php` → `AnnouncementResource`'s `CreateAnnouncement` page) or through code (`AnnouncementBuilder::make()->title(...)->banner()->save()`, which goes through `src/Actions/CreateAnnouncementAction.php`). Either way it lands as a row via `src/Models/Announcement.php`.

2. **The panel boots.** `src/AnnouncementsPlugin.php::boot()` loops over the enabled "banner-family" positions (`bannerPositions()` — top of page, top of content, content footer, page footer, navbar header, navbar footer) and, for each one, asks `src/Managers/RenderPositionManager.php` which real Filament render hook it maps to (`CONTENT_START`, `TOPBAR_BEFORE`, etc. — see `src/RenderPositions/DefaultRenderPositions.php`), then registers a Filament render hook there that renders `resources/views/filament/render-hooks/positioned.blade.php`.

3. **That wrapper view mounts a Livewire component:** `<livewire:filament-announcements::announcement-positioned :position="$position" />`. There is no PHP class named `AnnouncementPositioned` — see [the Livewire components section](#livewire-components-are-multi-file-not-classes) below before you go looking for one.

4. **The component queries.** `resources/views/livewire/announcement-positioned/announcement-positioned.php`'s `render()` calls `resolveForDriver(Driver::Banner, position: 'top_of_content')` (from `src/Livewire/Concerns/ResolvesDriverAnnouncements.php`), which calls `src/Support/VisibleAnnouncementsResolver.php::resolve()`. That's the one method that combines:
   - **Is it in its schedule window?** (`Announcement::withinScheduleWindow()`, from `src/Concerns/HasSchedule.php`)
   - **Does it target this recipient?** (`Announcement::audienceRules()` from `src/Concerns/HasAudience.php`, evaluated by `src/Contracts/AudienceResolverContract.php`'s implementation, which dispatches each rule to a `TargetStrategyContract` registered in `src/Managers/AudienceResolverManager.php`)
   - **Has this recipient already dismissed it?** (`announcement_dismissals` table)

   The underlying DB query result is cached (`config('filament-announcements.cache.*')`), invalidated automatically whenever an announcement is created/published/updated/expired/deleted (`src/Listeners/FlushAnnouncementCache.php`).

5. **Theming.** `src/Livewire/Concerns/RendersThemedAnnouncements.php` resolves each visible announcement's theme (its own `theme` column, else its driver's `defaultTheme()`, else the app-wide default) through `src/Managers/ThemeManager.php` and `src/Managers/ThemeRenderer.php`, producing a `RenderedTheme` DTO with ready-to-echo CSS classes (`$theme->containerClasses`, `$theme->textClasses`).

6. **It renders.** `resources/views/livewire/announcement-positioned/announcement-positioned.blade.php` loops over the visible announcements and echoes them, using classes from `resources/dist/filament-announcements.css` (registered via `FilamentAsset` in `FilamentAnnouncementsServiceProvider::registerAssets()`) plus the dynamic `$theme->*Classes`.

7. **The visitor interacts.** Clicking dismiss calls the component's `dismiss()` method, which calls `src/Services/TrackingService.php`, which fires an `AnnouncementDismissed` event, which `src/Listeners/RecordAnnouncementDismissal.php` persists via `src/Contracts/TrackingRepositoryContract.php` (`src/Repositories/EloquentTrackingRepository.php`). Next time `VisibleAnnouncementsResolver::resolve(excludeDismissed: true)` runs for that recipient, it's gone.

Every other driver (Modal, Toast, Sidebar, Notification Bell, ...) follows this exact same shape — steps 3–7 with a different component and a fixed (not admin-selectable) position. `Feed`/`Timeline` skip steps 2–3 entirely (they're not render-hook-driven — they're embedded in `src/Filament/Pages/AnnouncementCenterPage.php` instead). `Widget`/`DashboardCard` skip render hooks too — they're registered as ordinary Filament widgets (`AnnouncementsPlugin::register()`).

## Directory map

```
config/filament-announcements.php   Every extension point's config surface — read this file's comments before anything else
database/migrations/                Additive only — never edit a shipped migration, add a new one

src/
  AnnouncementsPlugin.php           The Filament Plugin class — register()/boot(), where render hooks get wired up
  FilamentAnnouncementsServiceProvider.php   Container bindings, event listeners, Livewire/asset registration

  Models/Announcement.php           The one table everything hangs off; other Models/* are its child tables (reads, views,
                                     dismissals, actions, attachments, logs) or standalone (AnnouncementTemplate)
  Concerns/                         Traits mixed into Announcement (HasAudience, HasSchedule, HasTracking, HasActions, ...)
                                     — if you're wondering "where does $announcement->foo() come from", it's in here

  Enums/                            Driver, Priority, Status, AnnouncementType, Theme, Layout, Animation, ShowStrategy,
                                     TargetType, RenderPosition, ... — read these first, they're the vocabulary

  Drivers/                          One class per visual style (BannerDriver, ModalDriver, ...) — mostly metadata now
                                     (see "the dead pipeline" in Known rough edges); DefaultDrivers.php is the registry
  RenderPositions/                  DefaultRenderPositions.php — the 8 built-in position -> Filament-render-hook mappings
  Managers/                         The *Manager classes behind every ::extend() call — DriverManager, ThemeManager,
                                     RenderPositionManager, AudienceResolverManager, VisibilityConditionManager

  Audience/                         Targeting: AudienceResolver (the pipeline) + Strategies/ (UserStrategy, RoleStrategy, ...)
  Visibility/                       A second, independent yes/no gate (VisibilityConditionContract) — env checks, gates, callbacks
  Scheduling/                       Publish/expire schedulers, recurrence calculation, ShowStrategy (Always/Once/PerVersion/...)
  Themes/                           ThemeContract implementations (Default, Minimal, Glass, Gradient, Modern) + discovery

  Support/VisibleAnnouncementsResolver.php   The one method almost everything calls — read this file second
  Support/DismissBypass.php         The secret-URL escape hatch for a strictly non-dismissible announcement
  Support/SimpleRenderPosition.php  The reusable RenderPositionContract implementation (key/hook/label triple)

  Builders/                         The fluent AnnouncementBuilder + its sub-builders (Audience/Action/Schedule)
  Actions/CreateAnnouncementAction.php   Turns a built AnnouncementData into a real, persisted Announcement

  Events/ + Listeners/              Two families: 6 tracking events (Seen/Read/Dismissed/Clicked/Accepted/Rejected) and
                                     5 lifecycle events (Created/Published/Expired/Deleted/Updated) — see the service
                                     provider's registerTrackingListeners()/registerLifecycleListeners()
  Jobs/                             Queued: publish/expire scheduled announcements
  Notifications/AnnouncementNotification.php   A plain Laravel notification (mail only) — you call
                                     $recipient->notify(new AnnouncementNotification($announcement)) yourself; nothing
                                     in the package triggers it automatically, and there's no package-specific channel
                                     abstraction — extend the class for other Laravel notification channels

  Filament/Resources/Announcements/ The admin CRUD: Schemas/AnnouncementForm.php (the create/edit form — likely what
                                     you want if you're adding a field), Tables/, RelationManagers/ (Actions, Attachments)
  Filament/Pages/                   Standalone nav pages: ChangelogPage-style pages went away — see README's "Changelog"
                                     section; AnnouncementCenterPage.php hosts Feed/Timeline
  Filament/Widgets/                 Dashboard widgets (not render-hook driven — registered via ->widgets())

  Livewire/Concerns/                The 3 shared traits every component uses — ResolvesDriverAnnouncements,
                                     RendersThemedAnnouncements, TracksAnnouncementImpressions. This is the ONLY thing
                                     left in src/Livewire/ — see below.

resources/
  views/livewire/{name}/{name}.php + {name}.blade.php   Every Livewire component — see next section, this is not optional reading
  views/filament/render-hooks/*.blade.php   One-line wrappers: `<livewire:filament-announcements::... />`
  views/filament/pages/, widgets/           Filament page/widget views (ordinary Blade, ordinary classes)
  dist/filament-announcements.css           The one CSS file — plain CSS, no Tailwind build step, no @apply
  lang/en/filament-announcements.php        All translation strings, one file
```

## Vocabulary (the words you'll see everywhere)

| Term | What it actually is | Where |
|---|---|---|
| **Driver** | The *visual component* — Banner, Modal, Toast, Sidebar, Notification Bell, Feed, Timeline, Widget, Dashboard Card | `Enums/Driver.php`, `Drivers/*.php` |
| **Position** | *Where on the page* — only meaningful for the Banner driver (top of page, top of content, content footer, page footer, navbar header, navbar footer); every other driver has one fixed, non-selectable position | `Enums/RenderPosition.php`, `Managers/RenderPositionManager.php` |
| **Theme** | The color/shape preset (Default, Minimal, Glass, Gradient, Modern) | `Enums/Theme.php`, `Themes/*.php` |
| **Layout** | Stacked vs Inline — only distinguishes the Banner driver's full-width-strip vs compact-pill rendering | `Enums/Layout.php` |
| **Type** | The *content classification* — Notice, Alert, Security, Changelog, ReleaseNotes, ... — independent of Driver (a Changelog-typed announcement can use any driver) | `Enums/AnnouncementType.php` |
| **Audience rule** | One `{type, value, id, exclude}` tuple in the `audience` JSON column, e.g. `{type: 'role', value: 'admin'}` | `Concerns/HasAudience.php`, `Data/AudienceRuleData.php` |
| **Target strategy** | The class that evaluates one audience rule type against a recipient (`UserStrategy`, `RoleStrategy`, ...) — this is the extension point for a custom targeting rule | `Audience/Strategies/*.php` |
| **Visibility condition** | A *second*, independent boolean gate, unrelated to audience (env checks, Laravel Gates, custom callbacks) | `Visibility/Conditions/*.php` |
| **Show strategy** | How often a recipient sees it once eligible — Always / Once / PerLogin / PerSession / PerVersion | `Enums/ShowStrategy.php`, `Scheduling/ShowStrategyEvaluator.php` |

## I want to... (cookbook)

**...change how a surface looks (colors, spacing, layout).**
Edit `resources/dist/filament-announcements.css`. It's plain CSS, no build step — just edit and reload. Class names follow `fi-filament-announcements-{component}__{element}` (BEM-ish). Don't add Tailwind utility classes back into the Blade views — that's the exact thing that got removed (see README's *Styling* section for why).

**...change one component's markup or behavior (e.g. add a field to the Modal).**
Go to `resources/views/livewire/announcement-modal/`. `announcement-modal.php` is the component class (an anonymous class — see below), `announcement-modal.blade.php` is its view. Edit both together; there's no separate class file to hunt for.

**...add a brand new display position (e.g. "below content").**
```php
app(\Rohanadhikari\FilamentAnnouncements\Managers\RenderPositionManager::class)->extend(
    'below_content',
    fn () => new \Rohanadhikari\FilamentAnnouncements\Support\SimpleRenderPosition(
        'below_content', \Filament\View\PanelsRenderHook::CONTENT_END, 'Below Content',
    ),
);
```
Do this in your own app's service provider, or via `config('filament-announcements.render_positions')`. Then add `'below_content'` to `AnnouncementsPlugin::bannerPositions()` if you want it in the default rotation, or just reference it directly via `->position('below_content')` on the Builder / the admin form's Position select (it appears automatically — that Select reads `RenderPositionManager::available()`).

**...add a brand new driver (a genuinely new visual component, not just a new position).**
1. Add a case to `Enums/Driver.php`.
2. Create the component the same way as any other: `resources/views/livewire/announcement-whatever/announcement-whatever.php` + `.blade.php` (copy an existing simple one, e.g. `announcement-sidebar/`, as a starting template).
3. Create a driver metadata class in `Drivers/` implementing `DisplayDriverContract` (copy `SidebarDriver.php`) — its `component()` method returns the string tag name `'filament-announcements::announcement-whatever'`, **not** a class reference (there is no class).
4. Register it in `Drivers/DefaultDrivers.php`.
5. Wire a render hook for it in `AnnouncementsPlugin::boot()` if it needs to render automatically (skip this if it's page/widget-driven like Feed/Timeline/Widget).

**...add a new audience targeting rule type (e.g. "subscription tier").**
Implement `Contracts/TargetStrategyContract.php` (copy `Audience/Strategies/RoleStrategy.php` — most strategies just extend `Audience/Strategies/Concerns/AbstractMembershipStrategy.php` and only need to say which two properties on the recipient to check). Register it:
```php
app(\Rohanadhikari\FilamentAnnouncements\Managers\AudienceResolverManager::class)
    ->extend('subscription-tier', fn () => new SubscriptionTierStrategy());
```
It shows up automatically in the admin form's Audience repeater (reads `AudienceResolverManager::availableStrategies()`) and is usable from the Builder via `->custom('subscription-tier', [...])`.

**...add a field to the admin create/edit form.**
`Filament/Resources/Announcements/Schemas/AnnouncementForm.php`. It's one big `Schema::components([...])` call, organized into `Section::make(...)` blocks by topic (Content, Classification, Presentation, Audience, Behavior, Scheduling, Organization, Advanced). Add your field to the relevant section, add the column to the migration + `Models/Announcement.php`'s `$fillable`/`casts()`, and mirror it in `Schemas/AnnouncementInfolist.php` if it should show on the View page.

**...send an announcement through another channel (Slack, database, broadcast, ...).**
There's no package-level channel abstraction for this — `Notifications/AnnouncementNotification.php` is a plain Laravel notification with only `via()`/`toMail()` implemented. Extend it (or write your own `Notification` class using `$announcement`) and add the matching `via()` entry + `toXxx()` method; Laravel's own notification system already supports every channel you'd want.

**...change what happens when an announcement is dismissed/read/clicked.**
Don't touch the Livewire components' `dismiss()`/`markRead()` methods — they just fire events via `Services/TrackingService.php`. Add a new listener on the relevant event in `Events/` (e.g. `AnnouncementDismissed`) instead, registered in `FilamentAnnouncementsServiceProvider::registerTrackingListeners()`.

**...understand why a `position` you set isn't showing up.**
`position` only does anything for the **Banner** driver. Every other driver ignores it entirely (`Driver::defaultPosition()` is fixed per-driver: Modal/Toast/FloatingCard always render at `overlay`, Sidebar always at `sidebar`, etc.) — this is deliberate, not a bug (see `AnnouncementsPlugin.php`'s doc comment on `bannerPositions()`).

### Livewire components are multi-file, not classes

There is **no `AnnouncementModal::class`, no `AnnouncementToast::class`, no class file at all** for any Livewire component in this package. Every one is a Livewire 4 **multi-file component**: a folder under `resources/views/livewire/{name}/` containing `{name}.php` (an *anonymous* class — `new class extends Component { ... }`, no `namespace` line) and `{name}.blade.php`. This was a deliberate choice (see the README's *Components* section for the reasoning and trade-off).

Practical consequences if you're used to normal Livewire:
- To test one: `Livewire::test('filament-announcements::announcement-modal')` — a string, not `SomeClass::class`.
- A driver's `component()` method returns that same string.
- If you `grep` for a component and only find the `.blade.php`, look in the *same folder* for the `.php` — it's there, just anonymous.
- The 3 shared traits (`ResolvesDriverAnnouncements` etc.) are normal, namespaced, autoloadable classes in `src/Livewire/Concerns/` — only the top-level component classes are anonymous. `use` them by fully-qualified name at the top of the `.php` file exactly like you would in a normal class.
- `render(): View` still works exactly as you'd expect (Livewire checks for a `render()` method before falling back to auto-rendering the sibling blade file) — this is how every component in this package passes computed data (`announcements`, `themes`, ...) to its view.

## Testing

```bash
composer test       # vendor/bin/pest
composer analyse     # vendor/bin/phpstan analyse (currently broken — see below)
composer format      # vendor/bin/pint (composer format:test to check without fixing)
```

Conventions used throughout `tests/`: plain `Announcement::create([...])` with explicit enum values (no factory for `Announcement` itself), `\App\Models\User::factory()` for recipients, `Livewire::test('filament-announcements::...')` / `Livewire::actingAs($user)` for components, `livewire()` helper for Filament Resource pages, fluent `expect()->toContain()/toBeTrue()/...` assertions.

## Known rough edges

- **~10 pre-existing test failures** (`Class "App\Models\User" not found`, `Call to undefined function livewire()`) are a missing dev-environment setup (no Testbench workbench, `pestphp/pest-plugin-livewire` never added to `composer.json`), not broken features. Don't chase these unless you're specifically fixing the test harness.
- **`phpstan.neon.dist` doesn't currently run** under the installed larastan version (two removed config keys). A `level: max` run once patched surfaces hundreds of pre-existing `mixed`-type findings across the whole codebase — that's the ceiling this repo has always been at, not something any one change broke.
- **The "full render pipeline"** (`Pipeline/AnnouncementRenderPipeline.php`, `Pipeline/Pipes/*.php`) and **every `DisplayDriverContract` method** (`view()`, `component()`, `supportsMultiple()`, `defaultTheme()` — the latter is the one exception, see below) are dead code at runtime — nothing calls them except their own tests. The actually-live rendering path is the hardcoded `<livewire:filament-announcements::...>` tag in each `resources/views/filament/render-hooks/*.blade.php` wrapper, plus `VisibleAnnouncementsResolver` + each component's own `render()`, as traced above. Don't be misled into thinking the pipeline or the driver classes' `component()` method is "the" way rendering is wired up; they're accurate, kept-up-to-date metadata (and `defaultTheme()` genuinely is read, by `RendersThemedAnnouncements`), but a parallel, mostly-unused structure alongside the real one. If you add a new driver, still fill in `component()`/`view()` correctly — some future dynamic-dispatch mechanism may read from them — just don't expect editing them alone to change what actually renders.
- **Recurrence** (`Data/RecurrenceRule.php`, `Scheduling/RecurrenceCalculator.php`) has no Builder API yet — set it via the admin form's `meta` KeyValue field (`meta['recurrence']`) until `ScheduleBuilder` grows a `recurring()` method.
