<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

use DateTimeImmutable;
use Rohanadhikari\FilamentAnnouncements\Enums\ShowStrategy;

final readonly class ScheduleData
{
    public function __construct(
        public ?DateTimeImmutable $publishAt = null,
        public ?DateTimeImmutable $expireAt = null,
        public ?string $timezone = null,
        public ShowStrategy $showStrategy = ShowStrategy::Always,
        public ?string $minVersion = null,
    ) {}
}
