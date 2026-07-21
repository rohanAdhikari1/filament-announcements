<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;

/**
 * Resolves a registered driver key into a concrete DisplayDriverContract
 * instance via the container, validates the result actually satisfies the
 * contract (a badly-written third-party ->extend() call fails loudly here
 * rather than producing a confusing error later), and caches the instance
 * so repeated resolution of the same key is free.
 */
final class DriverResolver
{
    /**
     * @var array<string, DisplayDriverContract>
     */
    private array $resolved = [];

    public function __construct(
        private readonly Container $container,
        private readonly DriverRegistry $registry,
    ) {}

    public function resolve(string $key): DisplayDriverContract
    {
        if (isset($this->resolved[$key])) {
            return $this->resolved[$key];
        }

        $factory = $this->registry->resolver($key);
        $driver = $factory($this->container);

        if (! $driver instanceof DisplayDriverContract) {
            throw new InvalidArgumentException(sprintf(
                'Display driver [%s] must resolve to an instance of %s, [%s] given.',
                $key,
                DisplayDriverContract::class,
                get_debug_type($driver),
            ));
        }

        return $this->resolved[$key] = $driver;
    }

    public function forget(string $key): void
    {
        unset($this->resolved[$key]);
    }
}
