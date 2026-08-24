<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Policies;

use Illuminate\Database\Eloquent\Model;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * A permissive default so the resource is usable out of the box — publish
 * this policy (`php artisan vendor:publish`) and tighten it, or replace
 * the binding in your own AuthServiceProvider, rather than editing the
 * package's copy.
 */
final class AnnouncementPolicy
{
    public function viewAny(Model $user): bool
    {
        return true;
    }

    public function view(Model $user, Announcement $announcement): bool
    {
        return true;
    }

    public function create(Model $user): bool
    {
        return true;
    }

    public function update(Model $user, Announcement $announcement): bool
    {
        return true;
    }

    public function delete(Model $user, Announcement $announcement): bool
    {
        return true;
    }

    public function deleteAny(Model $user): bool
    {
        return true;
    }

    public function restore(Model $user, Announcement $announcement): bool
    {
        return true;
    }

    public function restoreAny(Model $user): bool
    {
        return true;
    }

    public function forceDelete(Model $user, Announcement $announcement): bool
    {
        return true;
    }

    public function forceDeleteAny(Model $user): bool
    {
        return true;
    }

    /**
     * Custom ability backing the table/page "Publish" action. $announcement
     * is null when Filament checks the bulk action's own authorization,
     * which runs before any records are selected.
     */
    public function publish(Model $user, ?Announcement $announcement = null): bool
    {
        return true;
    }

    /**
     * Custom ability backing the table/page "Archive" action. $announcement
     * is null when Filament checks the bulk action's own authorization,
     * which runs before any records are selected.
     */
    public function archive(Model $user, ?Announcement $announcement = null): bool
    {
        return true;
    }
}
