<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners\Concerns;

trait ExtractsActorId
{
    private function actorId(mixed $actor): int|string|null
    {
        if (! is_object($actor)) {
            return null;
        }

        if (method_exists($actor, 'getKey')) {
            return $actor->getKey();
        }

        return $actor->id ?? null;
    }
}
