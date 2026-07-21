<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Illuminate\Database\Eloquent\Model;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * One implementation per delivery channel (Database, Mail, Broadcast,
 * Slack, Webhook). Distinct from a display Driver: a Driver renders an
 * announcement inside the app itself; a Channel delivers it somewhere
 * external to that — an inbox, a chat message, a webhook payload.
 */
interface NotificationChannelContract
{
    public function key(): string;

    /**
     * A precondition check specific to this channel type — e.g. Slack and
     * Webhook only send when their target URL is actually configured.
     * Whether an announcement requested this channel at all is a
     * separate, earlier check (meta['channels']), not this method's job.
     */
    public function shouldSend(Announcement $announcement): bool;

    public function send(Announcement $announcement, Model $recipient): void;
}
