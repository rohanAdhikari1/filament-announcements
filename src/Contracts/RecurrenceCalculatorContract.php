<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use DateTimeImmutable;
use Rohanadhikari\FilamentAnnouncements\Data\RecurrenceRule;

interface RecurrenceCalculatorContract
{
    /**
     * The next occurrence strictly after $after, or null if the
     * recurrence's endsAt has been reached.
     */
    public function nextOccurrence(RecurrenceRule $rule, DateTimeImmutable $after): ?DateTimeImmutable;
}
