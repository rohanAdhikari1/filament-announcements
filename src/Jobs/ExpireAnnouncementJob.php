<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Jobs;

use DateTimeImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Rohanadhikari\FilamentAnnouncements\Contracts\RecurrenceCalculatorContract;
use Rohanadhikari\FilamentAnnouncements\Data\RecurrenceRule;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * There is no announcement_recurrences table — a recurring announcement
 * carries its RecurrenceRule inside the existing meta JSON column, under
 * a "recurrence" key. This job is what actually reads that and rolls the
 * announcement forward instead of expiring it for good.
 */
final class ExpireAnnouncementJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly int $announcementId,
    ) {}

    public function handle(RecurrenceCalculatorContract $calculator): void
    {
        $announcement = Announcement::query()->find($this->announcementId);

        if ($announcement === null || $announcement->status !== Status::Published) {
            return;
        }

        if ($announcement->expire_at === null || $announcement->expire_at->isFuture()) {
            return;
        }

        $recurrence = $this->recurrenceRuleFrom($announcement);

        if ($recurrence === null) {
            $announcement->status = Status::Expired;
            $announcement->save();

            return;
        }

        // Preserve however long the announcement was originally scheduled
        // to stay visible for, applied to the newly computed window too.
        $originalWindowSeconds = $announcement->publish_at !== null
            ? $announcement->expire_at->getTimestamp() - $announcement->publish_at->getTimestamp()
            : null;

        // Anchored to publish_at, not expire_at: "recurs daily" describes
        // when the announcement next goes live, not when its visibility
        // window happened to end — those are only the same instant if the
        // window length is zero.
        $anchor = $announcement->publish_at ?? $announcement->expire_at;

        $next = $calculator->nextOccurrence(
            $recurrence,
            DateTimeImmutable::createFromInterface($anchor),
        );

        if ($next === null) {
            // The recurrence's endsAt has been reached.
            $announcement->status = Status::Expired;
            $announcement->save();

            return;
        }

        $announcement->status = Status::Scheduled;
        $announcement->publish_at = $next;
        $announcement->expire_at = $originalWindowSeconds !== null
            ? $next->modify("+{$originalWindowSeconds} seconds")
            : null;
        $announcement->save();
    }

    private function recurrenceRuleFrom(Announcement $announcement): ?RecurrenceRule
    {
        $data = $announcement->meta['recurrence'] ?? null;

        if (! is_array($data)) {
            return null;
        }

        return RecurrenceRule::fromArray($data);
    }
}
