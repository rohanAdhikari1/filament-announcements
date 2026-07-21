<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Illuminate\Support\Str;

/**
 * Applied to any model with a `uuid` column. Populates it on creation and
 * makes it the default route-model-binding key, so public-facing routes
 * (signed tracking links, attachment downloads) never expose sequential
 * primary keys.
 */
trait HasUuid
{
    protected static function bootHasUuid(): void
    {
        static::creating(function (self $model): void {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
