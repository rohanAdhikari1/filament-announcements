<?php

declare(strict_types=1);

use Rohanadhikari\FilamentAnnouncements\Data\RecurrenceRule;
use Rohanadhikari\FilamentAnnouncements\Enums\RecurrenceFrequency;
use Rohanadhikari\FilamentAnnouncements\Scheduling\RecurrenceCalculator;

beforeEach(function () {
    $this->calculator = new RecurrenceCalculator();
});

it('advances daily by the configured interval', function () {
    $after = new DateTimeImmutable('2026-07-20 09:00:00');
    $next = $this->calculator->nextOccurrence(new RecurrenceRule(RecurrenceFrequency::Daily, interval: 3), $after);

    expect($next->format('Y-m-d'))->toBe('2026-07-23');
});

it('finds a later matching weekday within the same week before jumping ahead', function () {
    // Monday, days = [Mon, Wed, Fri] -> next should be Wednesday, same week.
    $after = new DateTimeImmutable('2026-07-20 09:00:00');
    $next = $this->calculator->nextOccurrence(
        new RecurrenceRule(RecurrenceFrequency::Weekly, interval: 1, daysOfWeek: [1, 3, 5]),
        $after,
    );

    expect($next->format('Y-m-d D'))->toBe('2026-07-22 Wed');
});

it('jumps a full interval of weeks once the current week is exhausted', function () {
    // Friday, days = [Mon, Fri], interval 2 -> next Monday two weeks out.
    $after = new DateTimeImmutable('2026-07-24 09:00:00');
    $next = $this->calculator->nextOccurrence(
        new RecurrenceRule(RecurrenceFrequency::Weekly, interval: 2, daysOfWeek: [1, 5]),
        $after,
    );

    expect($next->format('Y-m-d'))->toBe('2026-08-03');
});

it('clamps a monthly day-of-month to the target month length', function () {
    $after = new DateTimeImmutable('2026-01-31 10:00:00');
    $next = $this->calculator->nextOccurrence(
        new RecurrenceRule(RecurrenceFrequency::Monthly, interval: 1, dayOfMonth: 31),
        $after,
    );

    expect($next->format('Y-m-d'))->toBe('2026-02-28');
});

it('returns null once the recurrence has passed its endsAt', function () {
    $after = new DateTimeImmutable('2026-07-20 09:00:00');
    $rule = new RecurrenceRule(
        RecurrenceFrequency::Daily,
        interval: 1,
        endsAt: new DateTimeImmutable('2026-07-20 12:00:00'),
    );

    expect($this->calculator->nextOccurrence($rule, $after))->toBeNull();
});
