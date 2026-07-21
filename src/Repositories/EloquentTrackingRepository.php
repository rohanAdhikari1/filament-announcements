<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Repositories;

use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementActionEventType;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementAction;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementActionEvent;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementDismissal;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementRead;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementView;

final class EloquentTrackingRepository implements TrackingRepositoryContract
{
    public function recordView(Announcement $announcement, mixed $recipient, array $context = []): AnnouncementView
    {
        // Deliberately always create(), never upsert: views are an
        // append-only impression log, a recipient may be recorded many
        // times.
        return AnnouncementView::query()->create([
            'announcement_id' => $announcement->getKey(),
            'user_id' => $this->recipientId($recipient),
            'session_id' => $this->sessionId($context),
            'viewed_at' => now(),
            'ip_address' => $context['ip_address'] ?? null,
            'user_agent' => $context['user_agent'] ?? null,
            'context' => $context,
        ]);
    }

    public function recordRead(
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
        ?int $readingTimeMs = null,
    ): AnnouncementRead {
        $userId = $this->recipientId($recipient);

        $attributes = [
            'read_at' => now(),
            'reading_time_ms' => $readingTimeMs,
            'context' => $context,
        ];

        if ($userId === null) {
            // Guests aren't deduplicated at the database level (no
            // stable identifier to key a unique constraint on), so each
            // read is its own row, matching the session_id index rather
            // than the (announcement_id, user_id) unique constraint.
            return AnnouncementRead::query()->create([
                'announcement_id' => $announcement->getKey(),
                'session_id' => $this->sessionId($context),
                ...$attributes,
            ]);
        }

        return AnnouncementRead::query()->updateOrCreate(
            ['announcement_id' => $announcement->getKey(), 'user_id' => $userId],
            $attributes,
        );
    }

    public function recordDismissal(
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
        ?string $reason = null,
    ): AnnouncementDismissal {
        $userId = $this->recipientId($recipient);

        $attributes = [
            'dismissed_at' => now(),
            'reason' => $reason,
            'context' => $context,
        ];

        if ($userId === null) {
            return AnnouncementDismissal::query()->create([
                'announcement_id' => $announcement->getKey(),
                'session_id' => $this->sessionId($context),
                ...$attributes,
            ]);
        }

        return AnnouncementDismissal::query()->updateOrCreate(
            ['announcement_id' => $announcement->getKey(), 'user_id' => $userId],
            $attributes,
        );
    }

    public function recordActionEvent(
        Announcement $announcement,
        mixed $recipient,
        AnnouncementActionEventType $type,
        ?AnnouncementAction $action = null,
        array $context = [],
    ): AnnouncementActionEvent {
        return AnnouncementActionEvent::query()->create([
            'announcement_id' => $announcement->getKey(),
            'action_id' => $action?->getKey(),
            'user_id' => $this->recipientId($recipient),
            'session_id' => $this->sessionId($context),
            'event_type' => $type,
            'context' => $context,
            'occurred_at' => now(),
        ]);
    }

    public function hasRead(Announcement $announcement, mixed $recipient): bool
    {
        $userId = $this->recipientId($recipient);

        if ($userId === null) {
            return false;
        }

        return AnnouncementRead::query()
            ->where('announcement_id', $announcement->getKey())
            ->where('user_id', $userId)
            ->exists();
    }

    public function hasDismissed(Announcement $announcement, mixed $recipient): bool
    {
        $userId = $this->recipientId($recipient);

        if ($userId === null) {
            return false;
        }

        return AnnouncementDismissal::query()
            ->where('announcement_id', $announcement->getKey())
            ->where('user_id', $userId)
            ->exists();
    }

    public function viewCount(Announcement $announcement): int
    {
        return AnnouncementView::query()
            ->where('announcement_id', $announcement->getKey())
            ->count();
    }

    public function actionEventCount(Announcement $announcement, AnnouncementActionEventType $type): int
    {
        return AnnouncementActionEvent::query()
            ->where('announcement_id', $announcement->getKey())
            ->where('event_type', $type)
            ->count();
    }

    private function recipientId(mixed $recipient): int|string|null
    {
        if (! is_object($recipient)) {
            return null;
        }

        if (method_exists($recipient, 'getKey')) {
            return $recipient->getKey();
        }

        return $recipient->id ?? null;
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function sessionId(array $context): ?string
    {
        return $context['session_id'] ?? null;
    }
}
