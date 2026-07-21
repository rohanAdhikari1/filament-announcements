<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Drivers\Concerns;

use Rohanadhikari\FilamentAnnouncements\Enums\DisplayType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;

/**
 * Ties a concrete driver class to its Driver enum case, deriving key()
 * and displayType() from it so that mapping only ever lives in one place
 * (Driver::displayType()) instead of being repeated in every driver class.
 */
trait RendersAnnouncement
{
    abstract public function driverEnum(): Driver;

    public function key(): string
    {
        return $this->driverEnum()->value;
    }

    public function displayType(): DisplayType
    {
        return $this->driverEnum()->displayType();
    }
}
