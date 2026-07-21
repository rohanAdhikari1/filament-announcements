<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * Panel targeting is about the current request context, not an attribute
 * of the recipient — the caller is expected to pass the active panel id
 * as $context['panel_id'].
 */
final class PanelStrategy implements TargetStrategyContract
{
    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool
    {
        $currentPanel = $context['panel_id'] ?? null;

        if ($currentPanel === null || $rule->targetValue === null) {
            return false;
        }

        return $rule->targetValue === $currentPanel;
    }
}
