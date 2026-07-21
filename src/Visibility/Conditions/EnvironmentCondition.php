<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Visibility\Conditions;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Support\Str;
use Rohanadhikari\FilamentAnnouncements\Contracts\VisibilityConditionContract;
use Rohanadhikari\FilamentAnnouncements\Data\VisibilityConditionRule;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Same approach as the audience system's EnvironmentStrategy: depends on
 * the config repository and Str::is() rather than the full Application
 * container, since that is all Laravel's own environment() matching
 * actually needs under the hood.
 */
final class EnvironmentCondition implements VisibilityConditionContract
{
    public function __construct(
        private readonly ConfigRepository $config,
    ) {}

    public function passes(
        VisibilityConditionRule $rule,
        Announcement $announcement,
        mixed $recipient,
        array $context = [],
    ): bool {
        if ($rule->value === null) {
            return false;
        }

        $current = (string) $this->config->get('app.env', 'production');

        return Str::is($rule->value, $current);
    }
}
