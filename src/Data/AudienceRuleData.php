<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

use Rohanadhikari\FilamentAnnouncements\Enums\TargetType;

final readonly class AudienceRuleData
{
    public function __construct(
        public TargetType $targetType,
        public ?string $targetValue = null,
        public ?int $targetId = null,
        public bool $isExclusion = false,
    ) {}
}
