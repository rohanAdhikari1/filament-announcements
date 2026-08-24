<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

final readonly class AudienceRuleData
{
    public function __construct(
        public string $targetType,
        public ?string $targetValue = null,
        public ?int $targetId = null,
        public bool $isExclusion = false,
    ) {}
}
