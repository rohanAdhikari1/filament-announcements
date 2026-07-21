<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Managers;

use Closure;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Contracts\ActionHandlerContract;

/**
 * Same register/resolve/cache/validate shape as every other manager in
 * this package. Keyed by the action's `handler` string (a class-string or
 * named reference), not by ActionType — several custom actions can share
 * the 'custom' ActionType while each resolving to a different handler.
 */
final class ActionManager
{
    /**
     * @var array<string, Closure(mixed): ActionHandlerContract>
     */
    private array $handlers = [];

    /**
     * @var array<string, ActionHandlerContract>
     */
    private array $resolved = [];

    public function __construct(
        private readonly Container $container,
    ) {}

    /**
     * @param  Closure(mixed): ActionHandlerContract  $resolver
     */
    public function extend(string $handlerKey, Closure $resolver): static
    {
        $this->handlers[$handlerKey] = $resolver;
        unset($this->resolved[$handlerKey]);

        return $this;
    }

    public function has(string $handlerKey): bool
    {
        return isset($this->handlers[$handlerKey]);
    }

    public function handler(string $handlerKey): ActionHandlerContract
    {
        if (isset($this->resolved[$handlerKey])) {
            return $this->resolved[$handlerKey];
        }

        if (! isset($this->handlers[$handlerKey])) {
            throw new InvalidArgumentException(sprintf(
                'No action handler is registered for [%s]. Registered: [%s].',
                $handlerKey,
                implode(', ', $this->availableHandlers()),
            ));
        }

        $handler = ($this->handlers[$handlerKey])($this->container);

        if (! $handler instanceof ActionHandlerContract) {
            throw new InvalidArgumentException(sprintf(
                'Action handler [%s] must resolve to an instance of %s, [%s] given.',
                $handlerKey,
                ActionHandlerContract::class,
                get_debug_type($handler),
            ));
        }

        return $this->resolved[$handlerKey] = $handler;
    }

    /**
     * @return array<int, string>
     */
    public function availableHandlers(): array
    {
        return array_keys($this->handlers);
    }
}
