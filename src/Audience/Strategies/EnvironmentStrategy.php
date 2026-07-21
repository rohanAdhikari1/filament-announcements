<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Strategies;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Support\Str;
use Rohanadhikari\FilamentAnnouncements\Contracts\TargetStrategyContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * Matches against the current environment (config('app.env')), supporting
 * the same wildcard patterns (e.g. 'staging*') as Laravel's own
 * Application::environment(), which is implemented the same way
 * internally — via Str::is(). Depending on the config repository rather
 * than the full Application container keeps this strategy resolvable
 * without a booted framework.
 */
final class EnvironmentStrategy implements TargetStrategyContract
{
    public function __construct(
        private readonly ConfigRepository $config,
    ) {}

    public function matches(AudienceRuleData $rule, mixed $recipient, array $context = []): bool
    {
        if ($rule->targetValue === null) {
            return false;
        }

        $current = (string) $this->config->get('app.env', 'production');

        return Str::is($rule->targetValue, $current);
    }
}
