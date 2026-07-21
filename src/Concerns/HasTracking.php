<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementActionEvent;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementDismissal;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementLog;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementRead;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementView;

/**
 * @mixin \Rohanadhikari\FilamentAnnouncements\Models\Announcement
 */
trait HasTracking
{
    /**
     * @return HasMany<AnnouncementRead, $this>
     */
    public function reads(): HasMany
    {
        return $this->hasMany(AnnouncementRead::class);
    }

    /**
     * @return HasMany<AnnouncementView, $this>
     */
    public function views(): HasMany
    {
        return $this->hasMany(AnnouncementView::class);
    }

    /**
     * @return HasMany<AnnouncementDismissal, $this>
     */
    public function dismissals(): HasMany
    {
        return $this->hasMany(AnnouncementDismissal::class);
    }

    /**
     * @return HasMany<AnnouncementLog, $this>
     */
    public function logs(): HasMany
    {
        return $this->hasMany(AnnouncementLog::class);
    }

    /**
     * @return HasMany<AnnouncementActionEvent, $this>
     */
    public function actionEvents(): HasMany
    {
        return $this->hasMany(AnnouncementActionEvent::class);
    }
}
