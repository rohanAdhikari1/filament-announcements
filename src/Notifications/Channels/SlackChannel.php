<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Notifications\Channels;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Rohanadhikari\FilamentAnnouncements\Contracts\NotificationChannelContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Channel;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Posts directly to a Slack Incoming Webhook URL via Laravel's own HTTP
 * client rather than depending on laravel/slack-notification-channel —
 * one fewer Composer dependency for a message shape this simple.
 */
final class SlackChannel implements NotificationChannelContract
{
    public function __construct(
        private readonly ConfigRepository $config,
    ) {}

    public function key(): string
    {
        return Channel::Slack->value;
    }

    public function shouldSend(Announcement $announcement): bool
    {
        return $this->webhookUrl() !== null;
    }

    public function send(Announcement $announcement, Model $recipient): void
    {
        $url = $this->webhookUrl();

        if ($url === null) {
            return;
        }

        Http::post($url, [
            'text' => sprintf('*%s*%s', $announcement->title, $announcement->description !== null
                ? "\n" . $announcement->description
                : ''),
        ]);
    }

    private function webhookUrl(): ?string
    {
        $url = $this->config->get('filament-announcements.channels.slack_webhook_url');

        return is_string($url) && $url !== '' ? $url : null;
    }
}
