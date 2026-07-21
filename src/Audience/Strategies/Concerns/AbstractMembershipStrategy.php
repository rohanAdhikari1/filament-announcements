<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies\Concerns;

use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * Shared matching logic for "does the recipient belong to X" strategies.
 * Framework-agnostic by design: it duck-types against a "current_{thing}_id"
 * attribute (the Jetstream convention for teams) and a plural collection
 * attribute, rather than requiring any specific package to be installed.
 */
abstract class AbstractMembershipStrategy implements TargetStrategyContract
{
    abstract protected function currentIdAttribute(): string;

    abstract protected function collectionAttribute(): string;

    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool
    {
        if (! is_object($recipient)) {
            return false;
        }

        $targetId = $rule->targetId !== null ? (string) $rule->targetId : null;
        $targetValue = $rule->targetValue !== null ? (string) $rule->targetValue : null;

        if ($targetId === null && $targetValue === null) {
            return false;
        }

        $currentId = $this->attribute($recipient, $this->currentIdAttribute());

        if ($currentId !== null && $this->idMatches($targetId, $targetValue, $currentId)) {
            return true;
        }

        $collection = $this->attribute($recipient, $this->collectionAttribute());

        if (is_iterable($collection)) {
            foreach ($collection as $member) {
                $memberId = is_object($member) && method_exists($member, 'getKey')
                    ? $member->getKey()
                    : $member;

                if ($this->idMatches($targetId, $targetValue, $memberId)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function idMatches(?string $targetId, ?string $targetValue, mixed $candidate): bool
    {
        $candidate = (string) $candidate;

        return $targetId === $candidate || $targetValue === $candidate;
    }

    private function attribute(object $recipient, string $key): mixed
    {
        if (method_exists($recipient, 'getAttribute')) {
            return $recipient->getAttribute($key);
        }

        return $recipient->{$key} ?? null;
    }
}
