<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementAction;

/**
 * @mixin \Rohanadhikari\FilamentAnnouncements\Models\Announcement
 */
trait HasActions
{
    /**
     * @return HasMany<AnnouncementAction, $this>
     */
    public function actions(): HasMany
    {
        return $this->hasMany(AnnouncementAction::class)->orderBy('sort_order');
    }
}
