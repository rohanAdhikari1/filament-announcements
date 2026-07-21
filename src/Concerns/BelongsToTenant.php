<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @mixin \Rohanadhikari\FilamentAnnouncements\Models\Announcement
 */
trait BelongsToTenant
{
    /**
     * @return MorphTo<Model, $this>
     */
    public function tenant(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @param  Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>  $query
     * @return Builder<\Rohanadhikari\FilamentAnnouncements\Models\Announcement>
     */
    public function scopeForTenant(Builder $query, ?Model $tenant): Builder
    {
        if ($tenant === null) {
            return $query->whereNull('tenant_type')->whereNull('tenant_id');
        }

        return $query
            ->where('tenant_type', $tenant->getMorphClass())
            ->where('tenant_id', $tenant->getKey());
    }
}
