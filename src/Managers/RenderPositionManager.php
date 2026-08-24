<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Closure;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Contracts\RenderPositionContract;

/**
 * Registers and resolves RenderPositionContract implementations, one per
 * position key. Folds storage + resolution + caching into a single class
 * (no separate Registry/Resolver split) since resolving a position is
 * cheap and there's no distinct second responsibility worth splitting
 * out — the same shape as AudienceResolverManager.
 */
final class RenderPositionManager
{
    /**
     * @var array<string, Closure(Container): RenderPositionContract>
     */
    private array $positions = [];

    /**
     * @var array<string, RenderPositionContract>
     */
    private array $resolved = [];

    public function __construct(
        private readonly Container $container,
    ) {}

    /**
     * @param Closure(Container): RenderPositionContract $resolver
     */
    public function extend(string $key, Closure $resolver): static
    {
        $this->positions[$key] = $resolver;
        unset($this->resolved[$key]);

        return $this;
    }

    public function has(string $key): bool
    {
        return isset($this->positions[$key]);
    }

    public function resolve(string $key): RenderPositionContract
    {
        if (isset($this->resolved[$key])) {
            return $this->resolved[$key];
        }

        if (!isset($this->positions[$key])) {
            throw new InvalidArgumentException(sprintf(
                'No render position is registered for key [%s]. Registered: [%s].',
                $key,
                implode(', ', $this->available()),
            ));
        }

        $position = ($this->positions[$key])($this->container);

        if (!$position instanceof RenderPositionContract) {
            throw new InvalidArgumentException(sprintf(
                'Render position [%s] must resolve to an instance of %s, [%s] given.',
                $key,
                RenderPositionContract::class,
                get_debug_type($position),
            ));
        }

        return $this->resolved[$key] = $position;
    }

    /**
     * @return array<int, string>
     */
    public function available(): array
    {
        return array_keys($this->positions);
    }
}
