<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Closure;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Enums\TargetType;

/**
 * Registers and resolves TargetStrategyContract implementations, one per
 * target type. Folds storage + resolution + caching + validation into a
 * single class (no separate Registry this time) since the strategy set is
 * small and there's no distinct second responsibility worth splitting out,
 * unlike the Driver system's DriverResolver.
 */
final class AudienceResolverManager
{
    /**
     * @var array<string, Closure(mixed): TargetStrategyContract>
     */
    private array $strategies = [];

    /**
     * @var array<string, TargetStrategyContract>
     */
    private array $resolved = [];

    public function __construct(
        private readonly Container $container,
    ) {}

    /**
     * Register or override the strategy for a target type. Accepts a
     * plain string as well as a TargetType case so a developer can wire
     * up a target type beyond the ones this package ships with.
     *
     * @param  Closure(mixed): TargetStrategyContract  $resolver
     */
    public function extend(TargetType|string $type, Closure $resolver): static
    {
        $key = $this->normalizeKey($type);
        $this->strategies[$key] = $resolver;
        unset($this->resolved[$key]);

        return $this;
    }

    public function has(TargetType|string $type): bool
    {
        return isset($this->strategies[$this->normalizeKey($type)]);
    }

    public function strategyFor(TargetType|string $type): TargetStrategyContract
    {
        $key = $this->normalizeKey($type);

        if (isset($this->resolved[$key])) {
            return $this->resolved[$key];
        }

        if (! isset($this->strategies[$key])) {
            throw new InvalidArgumentException(sprintf(
                'No audience strategy is registered for target type [%s]. Registered: [%s].',
                $key,
                implode(', ', $this->availableStrategies()),
            ));
        }

        $strategy = ($this->strategies[$key])($this->container);

        if (! $strategy instanceof TargetStrategyContract) {
            throw new InvalidArgumentException(sprintf(
                'Audience strategy for [%s] must resolve to an instance of %s, [%s] given.',
                $key,
                TargetStrategyContract::class,
                get_debug_type($strategy),
            ));
        }

        return $this->resolved[$key] = $strategy;
    }

    /**
     * @return array<int, string>
     */
    public function availableStrategies(): array
    {
        return array_keys($this->strategies);
    }

    private function normalizeKey(TargetType|string $type): string
    {
        return $type instanceof TargetType ? $type->value : $type;
    }
}
