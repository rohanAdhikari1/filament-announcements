<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Closure;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Contracts\ThemeContract;

/**
 * Pure storage for theme registrations. Mirrors DriverRegistry: holds no
 * container reference and performs no instantiation.
 */
final class ThemeRegistry
{
    /**
     * @var array<string, Closure(mixed): ThemeContract>
     */
    private array $themes = [];

    /**
     * @param  Closure(mixed): ThemeContract  $resolver
     */
    public function register(string $key, Closure $resolver): void
    {
        $this->themes[$key] = $resolver;
    }

    public function has(string $key): bool
    {
        return isset($this->themes[$key]);
    }

    /**
     * @return Closure(mixed): ThemeContract
     */
    public function resolver(string $key): Closure
    {
        if (! $this->has($key)) {
            throw new InvalidArgumentException(sprintf(
                'Theme [%s] is not registered. Registered themes: [%s].',
                $key,
                implode(', ', $this->keys()),
            ));
        }

        return $this->themes[$key];
    }

    public function forget(string $key): void
    {
        unset($this->themes[$key]);
    }

    /**
     * @return array<int, string>
     */
    public function keys(): array
    {
        return array_keys($this->themes);
    }
}
