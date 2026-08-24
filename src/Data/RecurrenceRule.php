<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Data;

use DateTimeImmutable;
use Rohanadhikari\FilamentAnnouncements\Enums\RecurrenceFrequency;

final readonly class RecurrenceRule
{
    /**
     * @param  array<int, int>|null  $daysOfWeek  ISO-8601 day numbers (1=Monday..7=Sunday); Weekly only.
     */
    public function __construct(
        public RecurrenceFrequency $frequency,
        public int $interval = 1,
        public ?array $daysOfWeek = null,
        public ?int $dayOfMonth = null,
        public ?string $timezone = null,
        public ?DateTimeImmutable $endsAt = null,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            frequency: RecurrenceFrequency::from((string) $data['frequency']),
            interval: (int) ($data['interval'] ?? 1),
            daysOfWeek: isset($data['days_of_week']) ? array_map(intval(...), $data['days_of_week']) : null,
            dayOfMonth: isset($data['day_of_month']) ? (int) $data['day_of_month'] : null,
            timezone: $data['timezone'] ?? null,
            endsAt: isset($data['ends_at']) ? new DateTimeImmutable($data['ends_at']) : null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'frequency' => $this->frequency->value,
            'interval' => $this->interval,
            'days_of_week' => $this->daysOfWeek,
            'day_of_month' => $this->dayOfMonth,
            'timezone' => $this->timezone,
            'ends_at' => $this->endsAt?->format(DateTimeImmutable::ATOM),
        ];
    }
}
