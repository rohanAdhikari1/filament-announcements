<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Scheduling;

use DateInterval;
use DateTimeImmutable;
use DateTimeZone;
use Rohanadhikari\FilamentAnnouncements\Contracts\RecurrenceCalculatorContract;
use Rohanadhikari\FilamentAnnouncements\Data\RecurrenceRule;
use Rohanadhikari\FilamentAnnouncements\Enums\RecurrenceFrequency;

final class RecurrenceCalculator implements RecurrenceCalculatorContract
{
    public function nextOccurrence(RecurrenceRule $rule, DateTimeImmutable $after): ?DateTimeImmutable
    {
        if ($rule->timezone !== null) {
            // Do the calendar arithmetic in the rule's own timezone so
            // "every day at 9am" stays 9am local time across a DST
            // transition, rather than drifting by an hour.
            $after = $after->setTimezone(new DateTimeZone($rule->timezone));
        }

        $next = match ($rule->frequency) {
            RecurrenceFrequency::Daily => $this->nextDaily($rule, $after),
            RecurrenceFrequency::Weekly => $this->nextWeekly($rule, $after),
            RecurrenceFrequency::Monthly => $this->nextMonthly($rule, $after),
        };

        if ($rule->endsAt !== null && $next > $rule->endsAt) {
            return null;
        }

        return $next;
    }

    private function nextDaily(RecurrenceRule $rule, DateTimeImmutable $after): DateTimeImmutable
    {
        return $after->add(new DateInterval("P{$rule->interval}D"));
    }

    /**
     * $after's own week always counts as "on-cycle" (it is either the
     * recurrence's anchor or a previously computed occurrence): if a
     * matching day remains later in that same week, it is the immediate
     * next occurrence and the interval is not consumed. Only once the
     * current week is exhausted does the search jump `interval` weeks
     * ahead and take the earliest matching day there.
     */
    private function nextWeekly(RecurrenceRule $rule, DateTimeImmutable $after): DateTimeImmutable
    {
        if ($rule->daysOfWeek === null || $rule->daysOfWeek === []) {
            return $after->add(new DateInterval('P' . ($rule->interval * 7) . 'D'));
        }

        $days = $rule->daysOfWeek;
        sort($days);

        $mondayOfAfterWeek = $after->modify('monday this week');

        foreach ($days as $isoDay) {
            $candidate = $mondayOfAfterWeek
                ->add(new DateInterval('P' . ($isoDay - 1) . 'D'))
                ->setTime((int) $after->format('H'), (int) $after->format('i'), (int) $after->format('s'));

            if ($candidate > $after) {
                return $candidate;
            }
        }

        $targetWeekMonday = $mondayOfAfterWeek->add(new DateInterval('P' . ($rule->interval * 7) . 'D'));

        return $targetWeekMonday
            ->add(new DateInterval('P' . ($days[0] - 1) . 'D'))
            ->setTime((int) $after->format('H'), (int) $after->format('i'), (int) $after->format('s'));
    }

    /**
     * When dayOfMonth (explicit or inherited from $after) exceeds the
     * target month's length — e.g. the 31st landing in February — it is
     * clamped to that month's actual last day rather than overflowing
     * into the following month, which is PHP's unhelpful default
     * behavior for raw date arithmetic.
     */
    private function nextMonthly(RecurrenceRule $rule, DateTimeImmutable $after): DateTimeImmutable
    {
        $target = $after->modify("first day of +{$rule->interval} month");

        $day = $rule->dayOfMonth ?? (int) $after->format('j');
        $lastDayOfTargetMonth = (int) $target->format('t');
        $day = min($day, $lastDayOfTargetMonth);

        return $target
            ->setDate((int) $target->format('Y'), (int) $target->format('n'), $day)
            ->setTime((int) $after->format('H'), (int) $after->format('i'), (int) $after->format('s'));
    }
}
