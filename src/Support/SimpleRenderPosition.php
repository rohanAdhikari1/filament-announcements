<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Support;

use Rohanadhikari\FilamentAnnouncements\Contracts\RenderPositionContract;

final readonly class SimpleRenderPosition implements RenderPositionContract
{
    public function __construct(
        private string $key,
        private string $hook,
        private string $label,
    ) {}

    public function key(): string
    {
        return $this->key;
    }

    public function hook(): string
    {
        return $this->hook;
    }

    public function label(): string
    {
        return $this->label;
    }
}
