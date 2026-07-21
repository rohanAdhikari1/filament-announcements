<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes;

use Closure;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Managers\DriverManager;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Pipeline\RenderContext;

final class ResolveDisplayDriver
{
    public function __construct(
        private readonly DriverManager $driverManager,
    ) {}

    public function handle(RenderContext $context, Closure $next): RenderContext
    {
        $context->rendered = $context->candidates
            ->map(function (Announcement $announcement) use ($context): ?RenderedAnnouncement {
                try {
                    $driver = $this->driverManager->driver($announcement->driver);
                } catch (InvalidArgumentException) {
                    // Only 8 of the 12 Driver enum cases have a registered
                    // implementation (a deliberate scope decision from the
                    // display driver architecture phase) — an announcement
                    // using one of the other four is skipped rather than
                    // taking down the render for every other announcement
                    // in the batch.
                    return null;
                }

                return new RenderedAnnouncement(
                    announcement: $announcement,
                    theme: $context->themes[$announcement->id],
                    driver: $driver,
                );
            })
            ->filter()
            ->values();

        return $next($context);
    }
}
