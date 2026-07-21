<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Notifications\Channels;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Rohanadhikari\FilamentAnnouncements\Contracts\NotificationChannelContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Channel;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class WebhookChannel implements NotificationChannelContract
{
    public function __construct(
        private readonly ConfigRepository $config,
    ) {}

    public function key(): string
    {
        return Channel::Webhook->value;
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
            'event' => 'announcement.notified',
            'announcement' => [
                'id' => $announcement->id,
                'uuid' => $announcement->uuid,
                'title' => $announcement->title,
                'description' => $announcement->description,
                'type' => $announcement->type->value,
                'priority' => $announcement->priority->value,
            ],
            'recipient_id' => $recipient->getKey(),
        ]);
    }

    private function webhookUrl(): ?string
    {
        $url = $this->config->get('filament-announcements.channels.webhook_url');

        return is_string($url) && $url !== '' ? $url : null;
    }
}
