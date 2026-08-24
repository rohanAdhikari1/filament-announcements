<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Enums\Animation;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Layout;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

final readonly class AnnouncementData
{
    /**
     * @param array<string, mixed>|null $content
     * @param array<int, AudienceRuleData> $audienceRules
     * @param array<int, ActionData> $actions
     */
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?array $content = null,
        public ?string $slug = null,
        public ?AnnouncementType $type = null,
        public ?Priority $priority = null,
        public ?string $color = null,
        public ?string $icon = null,
        public ?Driver $driver = null,
        public ?Theme $theme = null,
        public ?Layout $layout = null,
        public ?Animation $animation = null,
        public ?string $position = null,
        public bool $isSticky = false,
        public bool $isDismissible = true,
        public ?ScheduleData $schedule = null,
        public array $audienceRules = [],
        public Closure|bool|null $visibilityCondition = null,
        public array $actions = [],
        public bool $trackViews = false,
        public bool $trackReads = false,
        public bool $trackDismissals = false,
        public bool $trackClicks = false,
        public bool $trackReadingTime = false,
    ) {}
}
