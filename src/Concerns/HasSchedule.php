<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;

/**
 * @mixin \Rohanadhikari\FilamentAnnouncements\Models\Announcement
 */
trait HasSchedule
{
    /**
     * @param  Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>  $query
     * @return Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', Status::Published);
    }

    /**
     * Announcements that are published and currently inside their
     * publish/expire window — the core "would a recipient see this right
     * now" predicate, ahead of any audience/condition filtering.
     *
     * @param  Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>  $query
     * @return Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>
     */
    public function scopeWithinScheduleWindow(Builder $query): Builder
    {
        return $query
            ->published()
            ->where(function (Builder $query): void {
                $query->whereNull('publish_at')->orWhere('publish_at', '<=', now());
            })
            ->where(function (Builder $query): void {
                $query->whereNull('expire_at')->orWhere('expire_at', '>', now());
            });
    }

    /**
     * @param  Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>  $query
     * @return Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>
     */
    public function scopeDueForPublishing(Builder $query): Builder
    {
        return $query
            ->where('status', Status::Scheduled)
            ->whereNotNull('publish_at')
            ->where('publish_at', '<=', now());
    }

    /**
     * @param  Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>  $query
     * @return Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>
     */
    public function scopeDueForExpiry(Builder $query): Builder
    {
        return $query
            ->where('status', Status::Published)
            ->whereNotNull('expire_at')
            ->where('expire_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->status === Status::Published;
    }

    public function isExpired(): bool
    {
        return $this->expire_at !== null && $this->expire_at->isPast();
    }

    public function isWithinScheduleWindow(): bool
    {
        $afterPublish = $this->publish_at === null || $this->publish_at->isPast();
        $beforeExpiry = $this->expire_at === null || $this->expire_at->isFuture();

        return $this->isPublished() && $afterPublish && $beforeExpiry;
    }
}
