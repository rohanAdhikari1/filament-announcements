<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Closure;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Contracts\NotificationChannelContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Channel;

/**
 * Same shape as DriverManager/ThemeManager/AudienceResolverManager:
 * storage + resolution + caching + validation folded into one class.
 */
final class ChannelManager
{
    /**
     * @var array<string, Closure(mixed): NotificationChannelContract>
     */
    private array $channels = [];

    /**
     * @var array<string, NotificationChannelContract>
     */
    private array $resolved = [];

    public function __construct(
        private readonly Container $container,
    ) {}

    /**
     * @param  Closure(mixed): NotificationChannelContract  $resolver
     */
    public function extend(Channel|string $name, Closure $resolver): static
    {
        $key = $this->normalizeKey($name);
        $this->channels[$key] = $resolver;
        unset($this->resolved[$key]);

        return $this;
    }

    public function has(Channel|string $name): bool
    {
        return isset($this->channels[$this->normalizeKey($name)]);
    }

    public function channel(Channel|string $name): NotificationChannelContract
    {
        $key = $this->normalizeKey($name);

        if (isset($this->resolved[$key])) {
            return $this->resolved[$key];
        }

        if (! isset($this->channels[$key])) {
            throw new InvalidArgumentException(sprintf(
                'Notification channel [%s] is not registered. Registered: [%s].',
                $key,
                implode(', ', $this->availableChannels()),
            ));
        }

        $channel = ($this->channels[$key])($this->container);

        if (! $channel instanceof NotificationChannelContract) {
            throw new InvalidArgumentException(sprintf(
                'Notification channel [%s] must resolve to an instance of %s, [%s] given.',
                $key,
                NotificationChannelContract::class,
                get_debug_type($channel),
            ));
        }

        return $this->resolved[$key] = $channel;
    }

    /**
     * @return array<int, string>
     */
    public function availableChannels(): array
    {
        return array_keys($this->channels);
    }

    private function normalizeKey(Channel|string $name): string
    {
        return $name instanceof Channel ? $name->value : $name;
    }
}
