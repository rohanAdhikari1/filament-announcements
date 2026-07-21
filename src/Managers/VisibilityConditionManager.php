<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Closure;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityConditionContract;

/**
 * Mirrors AudienceResolverManager exactly: storage + resolution + caching
 * + validation folded into one class, keyed by an arbitrary string type
 * rather than a closed enum, so a developer can register a condition type
 * beyond the six built-in ones without needing a package change.
 */
final class VisibilityConditionManager
{
    /**
     * @var array<string, Closure(mixed): VisibilityConditionContract>
     */
    private array $conditions = [];

    /**
     * @var array<string, VisibilityConditionContract>
     */
    private array $resolved = [];

    public function __construct(
        private readonly Container $container,
    ) {}

    /**
     * @param  Closure(mixed): VisibilityConditionContract  $resolver
     */
    public function extend(string $type, Closure $resolver): static
    {
        $this->conditions[$type] = $resolver;
        unset($this->resolved[$type]);

        return $this;
    }

    public function has(string $type): bool
    {
        return isset($this->conditions[$type]);
    }

    public function conditionFor(string $type): VisibilityConditionContract
    {
        if (isset($this->resolved[$type])) {
            return $this->resolved[$type];
        }

        if (! isset($this->conditions[$type])) {
            throw new InvalidArgumentException(sprintf(
                'No visibility condition is registered for type [%s]. Registered: [%s].',
                $type,
                implode(', ', $this->availableConditions()),
            ));
        }

        $condition = ($this->conditions[$type])($this->container);

        if (! $condition instanceof VisibilityConditionContract) {
            throw new InvalidArgumentException(sprintf(
                'Visibility condition for [%s] must resolve to an instance of %s, [%s] given.',
                $type,
                VisibilityConditionContract::class,
                get_debug_type($condition),
            ));
        }

        return $this->resolved[$type] = $condition;
    }

    /**
     * @return array<int, string>
     */
    public function availableConditions(): array
    {
        return array_keys($this->conditions);
    }
}
