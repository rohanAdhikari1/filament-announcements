<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Illuminate\Foundation\Auth\User as Authenticatable;

trait ReferencesUserModel
{
    /**
     * @return class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected static function userModelClass(): string
    {
        /** @var class-string<\Illuminate\Database\Eloquent\Model> $model */
        $model = config('auth.providers.users.model', Authenticatable::class);

        return $model;
    }
}
