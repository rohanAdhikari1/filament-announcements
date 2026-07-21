<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

use Rohanadhikari\FilamentAnnouncements\Enums\ActionType;

final readonly class ActionData
{
    /**
     * @param  array<string, mixed>  $meta
     */
    public function __construct(
        public string $label,
        public ActionType $actionType,
        public ?string $url = null,
        public ?string $handler = null,
        public ?string $color = null,
        public ?string $icon = null,
        public int $sortOrder = 0,
        public bool $requiresConfirmation = false,
        public array $meta = [],
    ) {}
}
