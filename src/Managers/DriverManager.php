<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Closure;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Rohanadhikari\FilamentAnnouncements\Contracts\DisplayDriverContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;

/**
 * The public entry point for resolving display drivers — mirrors the shape
 * of Laravel's own Illuminate\Support\Manager (driver()/extend()), but
 * composes DriverRegistry (storage) and DriverResolver (instantiation +
 * caching) as injected collaborators rather than folding both
 * responsibilities into this one class.
 */
final class DriverManager
{
    public function __construct(
        private readonly DriverRegistry $registry,
        private readonly DriverResolver $resolver,
        private readonly ConfigRepository $config,
    ) {}

    public function driver(Driver|string|null $name = null): DisplayDriverContract
    {
        return $this->resolver->resolve($this->normalizeKey($name ?? $this->getDefaultDriver()));
    }

    /**
     * Register a custom or overriding driver. Third-party packages call
     * this from their own service provider to extend the package without
     * forking it.
     *
     * @param  Closure(mixed): DisplayDriverContract  $resolver
     */
    public function extend(Driver|string $name, Closure $resolver): static
    {
        $this->registry->register($this->normalizeKey($name), $resolver);
        $this->resolver->forget($this->normalizeKey($name));

        return $this;
    }

    public function has(Driver|string $name): bool
    {
        return $this->registry->has($this->normalizeKey($name));
    }

    public function getDefaultDriver(): string
    {
        return $this->config->get('filament-announcements.defaults.driver', Driver::Banner->value);
    }

    /**
     * @return array<int, string>
     */
    public function availableDrivers(): array
    {
        return $this->registry->keys();
    }

    private function normalizeKey(Driver|string $name): string
    {
        return $name instanceof Driver ? $name->value : $name;
    }
}
