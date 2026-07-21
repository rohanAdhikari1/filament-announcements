<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Closure;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;

/**
 * Pure storage for driver registrations. Holds no container reference and
 * performs no instantiation — that is DriverResolver's job. This class's
 * only responsibility is "which keys are registered, and what builds
 * them", so it can be unit-tested with no framework bootstrapping at all.
 */
final class DriverRegistry
{
    /**
     * @var array<string, Closure(mixed): DisplayDriverContract>
     */
    private array $drivers = [];

    /**
     * @param  Closure(mixed): DisplayDriverContract  $resolver
     */
    public function register(string $key, Closure $resolver): void
    {
        $this->drivers[$key] = $resolver;
    }

    public function has(string $key): bool
    {
        return isset($this->drivers[$key]);
    }

    /**
     * @return Closure(mixed): DisplayDriverContract
     */
    public function resolver(string $key): Closure
    {
        if (! $this->has($key)) {
            throw new InvalidArgumentException(sprintf(
                'Display driver [%s] is not registered. Registered drivers: [%s].',
                $key,
                implode(', ', $this->keys()),
            ));
        }

        return $this->drivers[$key];
    }

    public function forget(string $key): void
    {
        unset($this->drivers[$key]);
    }

    /**
     * @return array<int, string>
     */
    public function keys(): array
    {
        return array_keys($this->drivers);
    }
}
