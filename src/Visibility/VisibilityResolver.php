<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Visibility;

use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityResolverContract;
use Rohanadhikari\FilamentAnnouncements\Data\VisibilityConditionRule;
use Rohanadhikari\FilamentAnnouncements\Managers\VisibilityConditionManager;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class VisibilityResolver implements VisibilityResolverContract
{
    public function __construct(
        private readonly VisibilityConditionManager $conditions,
    ) {}

    public function resolve(Announcement $announcement, mixed $recipient, array $context = []): bool
    {
        $rules = $this->rulesFor($announcement);

        // No conditions configured at all: open, matching the audience
        // system's "no rules means everyone" default.
        if ($rules === []) {
            return true;
        }

        foreach ($rules as $rule) {
            if (! $this->conditions->conditionFor($rule->type)->passes($rule, $announcement, $recipient, $context)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array<int, VisibilityConditionRule>
     */
    private function rulesFor(Announcement $announcement): array
    {
        $data = $announcement->meta['visibility_conditions'] ?? null;

        if (! is_array($data)) {
            return [];
        }

        return array_map(
            static fn (array $rule): VisibilityConditionRule => VisibilityConditionRule::fromArray($rule),
            $data,
        );
    }
}
