<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Builders;

use Rohanadhikari\FilamentAnnouncements\Data\ActionData;
use Rohanadhikari\FilamentAnnouncements\Enums\ActionType;

/**
 * Immutable fluent sub-builder that accumulates an announcement's actions
 * (buttons). Every method returns a new instance with one more action
 * appended; nothing is ever mutated in place.
 */
final readonly class ActionBuilder
{
    /**
     * @param  array<int, ActionData>  $actions
     */
    private function __construct(
        private array $actions = [],
    ) {}

    public static function make(): self
    {
        return new self();
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function visitUrlAction(string $label, string $url, array $options = []): self
    {
        return $this->push(new ActionData(
            label: $label,
            actionType: ActionType::VisitUrl,
            url: $url,
            color: $options['color'] ?? null,
            icon: $options['icon'] ?? null,
            sortOrder: $options['sortOrder'] ?? count($this->actions),
            requiresConfirmation: $options['requiresConfirmation'] ?? false,
            meta: $options['meta'] ?? [],
        ));
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function dismissAction(string $label = 'Dismiss', array $options = []): self
    {
        return $this->push(new ActionData(
            label: $label,
            actionType: ActionType::Dismiss,
            color: $options['color'] ?? null,
            icon: $options['icon'] ?? null,
            sortOrder: $options['sortOrder'] ?? count($this->actions),
            requiresConfirmation: $options['requiresConfirmation'] ?? false,
            meta: $options['meta'] ?? [],
        ));
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function acceptAction(string $label = 'Accept', array $options = []): self
    {
        return $this->push(new ActionData(
            label: $label,
            actionType: ActionType::Accept,
            color: $options['color'] ?? null,
            icon: $options['icon'] ?? null,
            sortOrder: $options['sortOrder'] ?? count($this->actions),
            requiresConfirmation: $options['requiresConfirmation'] ?? false,
            meta: $options['meta'] ?? [],
        ));
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function rejectAction(string $label = 'Reject', array $options = []): self
    {
        return $this->push(new ActionData(
            label: $label,
            actionType: ActionType::Reject,
            color: $options['color'] ?? null,
            icon: $options['icon'] ?? null,
            sortOrder: $options['sortOrder'] ?? count($this->actions),
            requiresConfirmation: $options['requiresConfirmation'] ?? false,
            meta: $options['meta'] ?? [],
        ));
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function downloadAction(string $label, string $url, array $options = []): self
    {
        return $this->push(new ActionData(
            label: $label,
            actionType: ActionType::Download,
            url: $url,
            color: $options['color'] ?? null,
            icon: $options['icon'] ?? null,
            sortOrder: $options['sortOrder'] ?? count($this->actions),
            requiresConfirmation: $options['requiresConfirmation'] ?? false,
            meta: $options['meta'] ?? [],
        ));
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function livewireAction(string $label, string $method, array $options = []): self
    {
        return $this->push(new ActionData(
            label: $label,
            actionType: ActionType::LivewireAction,
            handler: $method,
            color: $options['color'] ?? null,
            icon: $options['icon'] ?? null,
            sortOrder: $options['sortOrder'] ?? count($this->actions),
            requiresConfirmation: $options['requiresConfirmation'] ?? false,
            meta: $options['meta'] ?? [],
        ));
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function filamentAction(string $label, string $name, array $options = []): self
    {
        return $this->push(new ActionData(
            label: $label,
            actionType: ActionType::FilamentAction,
            handler: $name,
            color: $options['color'] ?? null,
            icon: $options['icon'] ?? null,
            sortOrder: $options['sortOrder'] ?? count($this->actions),
            requiresConfirmation: $options['requiresConfirmation'] ?? false,
            meta: $options['meta'] ?? [],
        ));
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function customAction(string $label, string $handler, array $options = []): self
    {
        return $this->push(new ActionData(
            label: $label,
            actionType: ActionType::Custom,
            handler: $handler,
            color: $options['color'] ?? null,
            icon: $options['icon'] ?? null,
            sortOrder: $options['sortOrder'] ?? count($this->actions),
            requiresConfirmation: $options['requiresConfirmation'] ?? false,
            meta: $options['meta'] ?? [],
        ));
    }

    /**
     * @return array<int, ActionData>
     */
    public function toData(): array
    {
        return $this->actions;
    }

    private function push(ActionData $action): self
    {
        return new self([...$this->actions, $action]);
    }
}
