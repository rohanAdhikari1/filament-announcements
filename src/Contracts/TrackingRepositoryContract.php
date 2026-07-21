<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementActionEventType;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementAction;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementActionEvent;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementDismissal;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementRead;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementView;

/**
 * The persistence boundary for all six tracked interactions. Listeners
 * call this — never an Eloquent model directly — so the storage shape
 * (which tables, which upsert-vs-append semantics) stays swappable
 * without touching anything upstream of it.
 */
interface TrackingRepositoryContract
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function recordView(Announcement $announcement, mixed $recipient, array $context = []): AnnouncementView;

    /**
     * @param  array<string, mixed>  $context
     */
    public function recordRead(
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
        ?int $readingTimeMs = null,
    ): AnnouncementRead;

    /**
     * @param  array<string, mixed>  $context
     */
    public function recordDismissal(
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
        ?string $reason = null,
    ): AnnouncementDismissal;

    /**
     * @param  array<string, mixed>  $context
     */
    public function recordActionEvent(
        Announcement $announcement,
        mixed $recipient,
        AnnouncementActionEventType $type,
        ?AnnouncementAction $action = null,
        array $context = [],
    ): AnnouncementActionEvent;

    public function hasRead(Announcement $announcement, mixed $recipient): bool;

    public function hasDismissed(Announcement $announcement, mixed $recipient): bool;

    public function viewCount(Announcement $announcement): int;

    public function actionEventCount(Announcement $announcement, AnnouncementActionEventType $type): int;
}
