<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * Like PanelStrategy, tenant targeting is about the current request
 * context — the caller passes the active tenant (a model instance, or a
 * raw id) as $context['tenant'].
 */
final class TenantStrategy implements TargetStrategyContract
{
    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool
    {
        $tenant = $context['tenant'] ?? null;

        if ($tenant === null) {
            return false;
        }

        $tenantId = is_object($tenant) && method_exists($tenant, 'getKey')
            ? $tenant->getKey()
            : $tenant;

        if ($rule->targetId !== null) {
            return (string) $rule->targetId === (string) $tenantId;
        }

        return $rule->targetValue !== null && (string) $rule->targetValue === (string) $tenantId;
    }
}
