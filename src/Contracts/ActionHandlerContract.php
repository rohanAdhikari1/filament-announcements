<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementAction;

interface ActionHandlerContract
{
    public function handle(AnnouncementAction $action, Announcement $announcement, mixed $recipient): mixed;
}
