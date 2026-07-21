<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin \Rohanadhikari\FilamentAnnouncements\Models\Announcement
 */
trait BelongsToPanel
{
    /**
     * @param  Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>  $query
     * @return Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>
     */
    public function scopeForPanel(Builder $query, ?string $panelId): Builder
    {
        if ($panelId === null) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($panelId): void {
            $query->whereNull('panel_id')->orWhere('panel_id', $panelId);
        });
    }
}
