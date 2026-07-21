<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Services;

use Illuminate\Contracts\Events\Dispatcher;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementAccepted;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementClicked;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementDismissed;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementRead;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementRejected;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementSeen;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementAction;

/**
 * The public entry point a controller or Livewire component calls to
 * record an interaction. Deliberately thin: it only fires the matching
 * event and never touches the database itself — persistence lives behind
 * TrackingRepositoryContract, invoked by each event's Listener. This
 * keeps "something happened" (the event) and "how we store that" (the
 * repository) as two independently swappable concerns.
 */
final class TrackingService
{
    public function __construct(
        private readonly Dispatcher $events,
    ) {}

    /**
     * @param  array<string, mixed>  $context
     */
    public function recordSeen(Announcement $announcement, mixed $recipient, array $context = []): void
    {
        $this->events->dispatch(new AnnouncementSeen($announcement, $recipient, $context));
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public function recordRead(
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
        ?int $readingTimeMs = null,
    ): void {
        $this->events->dispatch(new AnnouncementRead($announcement, $recipient, $context, $readingTimeMs));
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public function recordDismissed(
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
        ?string $reason = null,
    ): void {
        $this->events->dispatch(new AnnouncementDismissed($announcement, $recipient, $context, $reason));
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public function recordClicked(
        Announcement $announcement,
        mixed $recipient,
        ?AnnouncementAction $action = null,
        array $context = [],
    ): void {
        $this->events->dispatch(new AnnouncementClicked($announcement, $recipient, $action, $context));
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public function recordAccepted(
        Announcement $announcement,
        mixed $recipient,
        ?AnnouncementAction $action = null,
        array $context = [],
    ): void {
        $this->events->dispatch(new AnnouncementAccepted($announcement, $recipient, $action, $context));
    }

    /**
     * @param  array<string, mixed>  $context
     */
    public function recordRejected(
        Announcement $announcement,
        mixed $recipient,
        ?AnnouncementAction $action = null,
        array $context = [],
    ): void {
        $this->events->dispatch(new AnnouncementRejected($announcement, $recipient, $action, $context));
    }
}
