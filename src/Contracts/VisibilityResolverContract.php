<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Distinct from AudienceResolverContract: audience answers "is this
 * recipient targeted at all" (roles, teams, tenants, ...); visibility
 * answers a separate question — arbitrary business conditions like "is
 * this feature flag on", "is the app in this environment", "does a
 * custom callback allow it" — that apply independently of who the
 * recipient is.
 */
interface VisibilityResolverContract
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function resolve(Announcement $announcement, mixed $recipient, array $context = []): bool;
}
