<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

final class UserStrategy implements TargetStrategyContract
{
    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool
    {
        if (! is_object($recipient)) {
            return false;
        }

        $recipientId = $this->recipientId($recipient);

        if ($recipientId === null) {
            return false;
        }

        if ($rule->targetId !== null) {
            return (string) $rule->targetId === (string) $recipientId;
        }

        return $rule->targetValue !== null && (string) $rule->targetValue === (string) $recipientId;
    }

    private function recipientId(object $recipient): int|string|null
    {
        if (method_exists($recipient, 'getKey')) {
            return $recipient->getKey();
        }

        return $recipient->id ?? null;
    }
}
