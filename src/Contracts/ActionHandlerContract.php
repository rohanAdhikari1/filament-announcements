<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementAction;

/**
 * One implementation per custom action type, resolved through
 * ActionManager. Built-in action types (visit_url, dismiss, accept,
 * reject, download) are handled directly by the frontend components;
 * this is the extension point for livewire_action/filament_action/custom.
 */
interface ActionHandlerContract
{
    public function handle(AnnouncementAction $action, Announcement $announcement, mixed $recipient): mixed;
}
