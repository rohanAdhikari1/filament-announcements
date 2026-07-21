<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementTarget;

/**
 * @mixin \Rohanadhikari\FilamentAnnouncements\Models\Announcement
 */
trait HasAudience
{
    /**
     * @return HasMany<AnnouncementTarget, $this>
     */
    public function targets(): HasMany
    {
        return $this->hasMany(AnnouncementTarget::class);
    }
}
