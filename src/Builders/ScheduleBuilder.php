<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Builders;

use DateTimeImmutable;
use DateTimeInterface;
use Rohanadhikari\FilamentAnnouncements\Data\ScheduleData;
use Rohanadhikari\FilamentAnnouncements\Enums\ShowStrategy;

/**
 * Immutable fluent sub-builder for an announcement's schedule. Every method
 * returns a new instance; nothing is ever mutated in place.
 */
final readonly class ScheduleBuilder
{
    private function __construct(
        private ?DateTimeImmutable $publishAt = null,
        private ?DateTimeImmutable $expireAt = null,
        private ?string $timezone = null,
        private ShowStrategy $showStrategy = ShowStrategy::Always,
        private ?string $minVersion = null,
    ) {}

    public static function make(): self
    {
        return new self();
    }

    public function publishAt(DateTimeInterface|string $at): self
    {
        return $this->with(['publishAt' => $this->toImmutable($at)]);
    }

    public function expireAt(DateTimeInterface|string $at): self
    {
        return $this->with(['expireAt' => $this->toImmutable($at)]);
    }

    public function timezone(string $timezone): self
    {
        return $this->with(['timezone' => $timezone]);
    }

    public function always(): self
    {
        return $this->with(['showStrategy' => ShowStrategy::Always]);
    }

    public function showOnce(): self
    {
        return $this->with(['showStrategy' => ShowStrategy::Once]);
    }

    public function perLogin(): self
    {
        return $this->with(['showStrategy' => ShowStrategy::PerLogin]);
    }

    public function perSession(): self
    {
        return $this->with(['showStrategy' => ShowStrategy::PerSession]);
    }

    public function perVersion(string $minVersion): self
    {
        return $this->with([
            'showStrategy' => ShowStrategy::PerVersion,
            'minVersion' => $minVersion,
        ]);
    }

    public function toData(): ScheduleData
    {
        return new ScheduleData(
            publishAt: $this->publishAt,
            expireAt: $this->expireAt,
            timezone: $this->timezone,
            showStrategy: $this->showStrategy,
            minVersion: $this->minVersion,
        );
    }

    private function toImmutable(DateTimeInterface|string $value): DateTimeImmutable
    {
        if ($value instanceof DateTimeImmutable) {
            return $value;
        }

        if ($value instanceof DateTimeInterface) {
            return DateTimeImmutable::createFromInterface($value);
        }

        return new DateTimeImmutable($value);
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function with(array $changes): self
    {
        return new self(...array_merge(get_object_vars($this), $changes));
    }
}
