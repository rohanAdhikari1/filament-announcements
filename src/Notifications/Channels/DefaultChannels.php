<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Notifications\Channels;

use Illuminate\Contracts\Container\Container;
use Rohanadhikari\FilamentAnnouncements\Contracts\NotificationChannelContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Channel;
use Rohanadhikari\FilamentAnnouncements\Managers\ChannelManager;

final class DefaultChannels
{
    public static function register(ChannelManager $manager): void
    {
        $manager->extend(Channel::DatabaseNotification, static fn (): NotificationChannelContract => new DatabaseChannel());
        $manager->extend(Channel::Mail, static fn (): NotificationChannelContract => new MailChannel());
        $manager->extend(Channel::Broadcast, static fn (): NotificationChannelContract => new BroadcastChannel());

        $manager->extend(
            Channel::Slack,
            static fn (Container $app): NotificationChannelContract => new SlackChannel($app->make('config')),
        );

        $manager->extend(
            Channel::Webhook,
            static fn (Container $app): NotificationChannelContract => new WebhookChannel($app->make('config')),
        );
    }
}
