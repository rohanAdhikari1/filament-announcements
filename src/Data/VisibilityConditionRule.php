<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

/**
 * Like RecurrenceRule, there is no dedicated column or table for this —
 * visibility conditions live inside the existing announcements.meta JSON
 * column, under a "visibility_conditions" key, as a list of these.
 */
final readonly class VisibilityConditionRule
{
    public function __construct(
        public string $type,
        public ?string $value = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) $data['type'],
            value: isset($data['value']) ? (string) $data['value'] : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'value' => $this->value,
        ];
    }
}
