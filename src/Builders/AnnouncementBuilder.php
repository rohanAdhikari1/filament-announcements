<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Builders;

use BackedEnum;
use Closure;
use Illuminate\Support\Traits\Macroable;
use Rohanadhikari\FilamentAnnouncements\Data\ActionData;
use Rohanadhikari\FilamentAnnouncements\Data\AnnouncementData;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;
use Rohanadhikari\FilamentAnnouncements\Data\ScheduleData;
use Rohanadhikari\FilamentAnnouncements\Enums\Animation;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Layout;
use Rohanadhikari\FilamentAnnouncements\Enums\Position;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

/**
 * Immutable, fluent Builder for constructing an AnnouncementData Product.
 *
 * Every method returns a new instance — nothing is ever mutated in place —
 * so a partially-configured builder can be safely branched, reused, or
 * passed around without one caller's chain affecting another's. This class
 * performs no I/O and touches no database; persisting the resulting
 * AnnouncementData is a separate concern (an Action/Repository) left to a
 * later phase.
 */
final readonly class AnnouncementBuilder
{
    use Macroable;

    /**
     * @param  array<string, mixed>|null  $content
     * @param  array<int, AudienceRuleData>  $audienceRules
     * @param  array<int, ActionData>  $actions
     */
    private function __construct(
        private ?string $title = null,
        private ?string $description = null,
        private ?array $content = null,
        private ?string $slug = null,
        private ?AnnouncementType $type = null,
        private ?Priority $priority = null,
        private ?string $color = null,
        private ?string $icon = null,
        private ?Driver $driver = null,
        private ?Theme $theme = null,
        private ?Layout $layout = null,
        private ?Animation $animation = null,
        private ?Position $position = null,
        private bool $isSticky = false,
        private bool $isDismissible = true,
        private ?ScheduleData $schedule = null,
        private array $audienceRules = [],
        private Closure|bool|null $visibilityCondition = null,
        private array $actions = [],
        private bool $trackViews = false,
        private bool $trackReads = false,
        private bool $trackDismissals = false,
        private bool $trackClicks = false,
        private bool $trackReadingTime = false,
    ) {}

    public static function make(?string $slug = null): self
    {
        return new self(slug: $slug);
    }

    // ------------------------------------------------------------------
    // Identity & content
    // ------------------------------------------------------------------

    public function title(string $title): self
    {
        return $this->with(['title' => $title]);
    }

    public function description(string $description): self
    {
        return $this->with(['description' => $description]);
    }

    /**
     * @param  array<string, mixed>  $content
     */
    public function content(array $content): self
    {
        return $this->with(['content' => $content]);
    }

    public function slug(string $slug): self
    {
        return $this->with(['slug' => $slug]);
    }

    // ------------------------------------------------------------------
    // Type
    // ------------------------------------------------------------------

    public function type(AnnouncementType|string $type): self
    {
        return $this->with(['type' => self::resolveEnum(AnnouncementType::class, $type)]);
    }

    public function announcement(): self
    {
        return $this->type(AnnouncementType::Announcement);
    }

    public function notice(): self
    {
        return $this->type(AnnouncementType::Notice);
    }

    public function alert(): self
    {
        return $this->type(AnnouncementType::Alert);
    }

    public function maintenance(): self
    {
        return $this->type(AnnouncementType::Maintenance);
    }

    public function security(): self
    {
        return $this->type(AnnouncementType::Security);
    }

    public function changelog(): self
    {
        return $this->type(AnnouncementType::Changelog);
    }

    public function promotion(): self
    {
        return $this->type(AnnouncementType::Promotion);
    }

    public function warning(): self
    {
        return $this->type(AnnouncementType::Warning);
    }

    public function releaseNotes(): self
    {
        return $this->type(AnnouncementType::ReleaseNotes);
    }

    public function custom(): self
    {
        return $this->type(AnnouncementType::Custom);
    }

    // ------------------------------------------------------------------
    // Priority
    // ------------------------------------------------------------------

    public function priority(Priority|string $priority): self
    {
        return $this->with(['priority' => self::resolveEnum(Priority::class, $priority)]);
    }

    public function critical(): self
    {
        return $this->priority(Priority::Critical);
    }

    public function high(): self
    {
        return $this->priority(Priority::High);
    }

    public function medium(): self
    {
        return $this->priority(Priority::Medium);
    }

    public function low(): self
    {
        return $this->priority(Priority::Low);
    }

    public function info(): self
    {
        return $this->priority(Priority::Info);
    }

    // ------------------------------------------------------------------
    // Color (independent of type/priority — e.g. ->color('warning'))
    // ------------------------------------------------------------------

    public function color(string $color): self
    {
        return $this->with(['color' => $color]);
    }

    public function danger(): self
    {
        return $this->color('danger');
    }

    public function success(): self
    {
        return $this->color('success');
    }

    // ------------------------------------------------------------------
    // Display driver
    // ------------------------------------------------------------------

    public function driver(Driver|string $driver): self
    {
        return $this->with(['driver' => self::resolveEnum(Driver::class, $driver)]);
    }

    public function banner(): self
    {
        return $this->driver(Driver::Banner);
    }

    public function topBar(): self
    {
        return $this->driver(Driver::TopBar);
    }

    public function bottomBar(): self
    {
        return $this->driver(Driver::BottomBar);
    }

    public function toast(): self
    {
        return $this->driver(Driver::Toast);
    }

    public function modal(): self
    {
        return $this->driver(Driver::Modal);
    }

    public function widget(): self
    {
        return $this->driver(Driver::Widget);
    }

    public function sidebar(): self
    {
        return $this->driver(Driver::Sidebar);
    }

    public function dashboardCard(): self
    {
        return $this->driver(Driver::DashboardCard);
    }

    public function floatingCard(): self
    {
        return $this->driver(Driver::FloatingCard);
    }

    public function notificationBell(): self
    {
        return $this->driver(Driver::NotificationBell);
    }

    public function feed(): self
    {
        return $this->driver(Driver::Feed);
    }

    public function timeline(): self
    {
        return $this->driver(Driver::Timeline);
    }

    // ------------------------------------------------------------------
    // Appearance
    // ------------------------------------------------------------------

    public function icon(string $icon): self
    {
        return $this->with(['icon' => $icon]);
    }

    public function theme(Theme|string $theme): self
    {
        return $this->with(['theme' => self::resolveEnum(Theme::class, $theme)]);
    }

    public function layout(Layout|string $layout): self
    {
        return $this->with(['layout' => self::resolveEnum(Layout::class, $layout)]);
    }

    public function animation(Animation|string $animation): self
    {
        return $this->with(['animation' => self::resolveEnum(Animation::class, $animation)]);
    }

    public function position(Position|string $position): self
    {
        return $this->with(['position' => self::resolveEnum(Position::class, $position)]);
    }

    // ------------------------------------------------------------------
    // Behavior
    // ------------------------------------------------------------------

    public function sticky(bool $sticky = true): self
    {
        return $this->with(['isSticky' => $sticky]);
    }

    public function dismissible(bool $dismissible = true): self
    {
        return $this->with(['isDismissible' => $dismissible]);
    }

    // ------------------------------------------------------------------
    // Scheduling
    // ------------------------------------------------------------------

    /**
     * @param  Closure(ScheduleBuilder): ScheduleBuilder  $callback
     */
    public function schedule(Closure $callback): self
    {
        $result = $callback(ScheduleBuilder::make());

        return $this->with(['schedule' => $result->toData()]);
    }

    // ------------------------------------------------------------------
    // Audience targeting
    // ------------------------------------------------------------------

    /**
     * @param  Closure(AudienceBuilder): AudienceBuilder  $callback
     */
    public function audience(Closure $callback): self
    {
        $result = $callback(AudienceBuilder::make());

        return $this->appendAudienceRules($result->toData());
    }

    /**
     * @param  Closure(AudienceBuilder): AudienceBuilder  $callback
     */
    public function exclude(Closure $callback): self
    {
        $result = $callback(AudienceBuilder::make());

        $excluded = array_map(
            fn (AudienceRuleData $rule): AudienceRuleData => new AudienceRuleData(
                targetType: $rule->targetType,
                targetValue: $rule->targetValue,
                targetId: $rule->targetId,
                isExclusion: true,
            ),
            $result->toData(),
        );

        return $this->appendAudienceRules($excluded);
    }

    /**
     * @param  array<int, int|string>  $ids
     */
    public function users(array $ids): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->users($ids)->toData());
    }

    /**
     * @param  array<int, string>  $roles
     */
    public function roles(array $roles): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->roles($roles)->toData());
    }

    /**
     * @param  array<int, string>  $permissions
     */
    public function permissions(array $permissions): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->permissions($permissions)->toData());
    }

    /**
     * @param  array<int, int|string>  $tenants
     */
    public function tenants(array $tenants): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->tenants($tenants)->toData());
    }

    /**
     * @param  array<int, string>  $panels
     */
    public function panels(array $panels): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->panels($panels)->toData());
    }

    /**
     * @param  array<int, int|string>  $teams
     */
    public function teams(array $teams): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->teams($teams)->toData());
    }

    /**
     * @param  array<int, int|string>  $organizations
     */
    public function organizations(array $organizations): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->organizations($organizations)->toData());
    }

    public function featureFlag(string $flag): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->featureFlag($flag)->toData());
    }

    /**
     * @param  string|array<int, string>  $environment
     */
    public function environment(string|array $environment): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->environment($environment)->toData());
    }

    /**
     * @param  string|array<int, string>  $locale
     */
    public function locale(string|array $locale): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->locale($locale)->toData());
    }

    /**
     * @param  string|array<int, string>  $country
     */
    public function country(string|array $country): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->country($country)->toData());
    }

    /**
     * @param  string|array<int, string>  $timezone
     */
    public function timezone(string|array $timezone): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->timezone($timezone)->toData());
    }

    public function callback(string $reference): self
    {
        return $this->appendAudienceRules(AudienceBuilder::make()->callback($reference)->toData());
    }

    // ------------------------------------------------------------------
    // Visibility conditions
    // ------------------------------------------------------------------

    public function visible(Closure|bool $condition): self
    {
        return $this->with(['visibilityCondition' => $condition]);
    }

    // ------------------------------------------------------------------
    // Actions
    // ------------------------------------------------------------------

    /**
     * @param  Closure(ActionBuilder): ActionBuilder  $callback
     */
    public function actions(Closure $callback): self
    {
        $result = $callback(ActionBuilder::make());

        return $this->with(['actions' => [...$this->actions, ...$result->toData()]]);
    }

    // ------------------------------------------------------------------
    // Tracking
    // ------------------------------------------------------------------

    public function trackViews(bool $enabled = true): self
    {
        return $this->with(['trackViews' => $enabled]);
    }

    public function trackReads(bool $enabled = true): self
    {
        return $this->with(['trackReads' => $enabled]);
    }

    public function trackDismissals(bool $enabled = true): self
    {
        return $this->with(['trackDismissals' => $enabled]);
    }

    public function trackClicks(bool $enabled = true): self
    {
        return $this->with(['trackClicks' => $enabled]);
    }

    public function trackReadingTime(bool $enabled = true): self
    {
        return $this->with(['trackReadingTime' => $enabled]);
    }

    /**
     * Convenience switch that enables every tracking dimension at once.
     */
    public function analytics(bool $enabled = true): self
    {
        return $this->with([
            'trackViews' => $enabled,
            'trackReads' => $enabled,
            'trackDismissals' => $enabled,
            'trackClicks' => $enabled,
            'trackReadingTime' => $enabled,
        ]);
    }

    // ------------------------------------------------------------------
    // Terminal
    // ------------------------------------------------------------------

    /**
     * Produce the immutable Product. This performs no I/O — persisting it
     * is the responsibility of a separate Action/Repository.
     */
    public function build(): AnnouncementData
    {
        return new AnnouncementData(...get_object_vars($this));
    }

    /**
     * @param  array<int, AudienceRuleData>  $newRules
     */
    private function appendAudienceRules(array $newRules): self
    {
        return $this->with(['audienceRules' => [...$this->audienceRules, ...$newRules]]);
    }

    /**
     * @template T of BackedEnum
     *
     * @param  class-string<T>  $enumClass
     * @param  T|string  $value
     * @return T
     */
    private static function resolveEnum(string $enumClass, BackedEnum|string $value): BackedEnum
    {
        return is_string($value) ? $enumClass::from($value) : $value;
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function with(array $changes): self
    {
        return new self(...array_merge(get_object_vars($this), $changes));
    }
}
