<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementCreated;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementDeleted;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementExpired;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementPublished;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementUpdated;

/**
 * Hooked into Eloquent's own created/updated/deleting lifecycle rather than
 * requiring every call site to fire these events by hand — which means
 * they fire automatically no matter whether an announcement was saved
 * from the admin panel, a future Action class, or (as already happens
 * today) PublishAnnouncementJob/ExpireAnnouncementJob from the scheduling
 * phase, with zero changes needed to any of those call sites.
 *
 * Deletion is hooked via `deleting` (before) rather than `deleted`
 * (after) deliberately: announcement_logs.announcement_id is a real
 * foreign key, so the row must still exist at the moment the audit log
 * entry referencing it is inserted — true for a soft delete either way,
 * but only true before a forceDelete(), not after.
 */
trait FiresLifecycleEvents
{
    protected static function bootFiresLifecycleEvents(): void
    {
        static::created(function (self $model): void {
            event(new AnnouncementCreated($model, auth()->user()));
        });

        static::updated(function (self $model): void {
            if ($model->wasChanged('status') && $model->status === Status::Published) {
                event(new AnnouncementPublished($model, auth()->user()));

                return;
            }

            if ($model->wasChanged('status') && $model->status === Status::Expired) {
                event(new AnnouncementExpired($model, auth()->user()));

                return;
            }

            event(new AnnouncementUpdated($model, auth()->user(), $model->getChanges()));
        });

        static::deleting(function (self $model): void {
            event(new AnnouncementDeleted($model, auth()->user()));
        });
    }
}
