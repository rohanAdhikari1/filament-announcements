<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Builders;

use Closure;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;
use Rohanadhikari\FilamentAnnouncements\Enums\TargetType;

/**
 * Immutable fluent sub-builder that accumulates audience targeting rules.
 * Every method returns a new instance with one more rule appended; nothing
 * is ever mutated in place.
 */
final readonly class AudienceBuilder
{
    /**
     * @param  array<int, AudienceRuleData>  $rules
     */
    private function __construct(
        private array $rules = [],
    ) {}

    public static function make(): self
    {
        return new self();
    }

    /**
     * @param  array<int, int|string>  $ids
     */
    public function users(array $ids): self
    {
        return $this->withRulesFor(TargetType::User, $ids);
    }

    /**
     * @param  array<int, string>  $roles
     */
    public function roles(array $roles): self
    {
        return $this->withRulesFor(TargetType::Role, $roles);
    }

    /**
     * @param  array<int, string>  $permissions
     */
    public function permissions(array $permissions): self
    {
        return $this->withRulesFor(TargetType::Permission, $permissions);
    }

    /**
     * @param  array<int, int|string>  $tenants
     */
    public function tenants(array $tenants): self
    {
        return $this->withRulesFor(TargetType::Tenant, $tenants);
    }

    /**
     * @param  array<int, string>  $panels
     */
    public function panels(array $panels): self
    {
        return $this->withRulesFor(TargetType::Panel, $panels);
    }

    /**
     * @param  array<int, int|string>  $teams
     */
    public function teams(array $teams): self
    {
        return $this->withRulesFor(TargetType::Team, $teams);
    }

    /**
     * @param  array<int, int|string>  $organizations
     */
    public function organizations(array $organizations): self
    {
        return $this->withRulesFor(TargetType::Organization, $organizations);
    }

    public function featureFlag(string $flag): self
    {
        return $this->withRulesFor(TargetType::FeatureFlag, [$flag]);
    }

    /**
     * @param  string|array<int, string>  $environment
     */
    public function environment(string|array $environment): self
    {
        return $this->withRulesFor(TargetType::Environment, (array) $environment);
    }

    /**
     * @param  string|array<int, string>  $locale
     */
    public function locale(string|array $locale): self
    {
        return $this->withRulesFor(TargetType::Locale, (array) $locale);
    }

    /**
     * @param  string|array<int, string>  $country
     */
    public function country(string|array $country): self
    {
        return $this->withRulesFor(TargetType::Country, (array) $country);
    }

    /**
     * @param  string|array<int, string>  $timezone
     */
    public function timezone(string|array $timezone): self
    {
        return $this->withRulesFor(TargetType::Timezone, (array) $timezone);
    }

    /**
     * Registers a reusable, named condition (resolved through the
     * ConditionManager in a later phase) rather than a raw closure —
     * closures are never persisted directly.
     */
    public function callback(string $reference): self
    {
        return $this->withRulesFor(TargetType::Callback, [$reference]);
    }

    /**
     * Compose a nested set of rules and mark all of them as exclusions.
     *
     * @param  Closure(self): self  $callback
     */
    public function exclude(Closure $callback): self
    {
        $excluded = $callback(self::make());

        $excludedRules = array_map(
            fn (AudienceRuleData $rule): AudienceRuleData => new AudienceRuleData(
                targetType: $rule->targetType,
                targetValue: $rule->targetValue,
                targetId: $rule->targetId,
                isExclusion: true,
            ),
            $excluded->rules,
        );

        return new self([...$this->rules, ...$excludedRules]);
    }

    /**
     * @return array<int, AudienceRuleData>
     */
    public function toData(): array
    {
        return $this->rules;
    }

    /**
     * @param  array<int, int|string>  $values
     */
    private function withRulesFor(TargetType $type, array $values): self
    {
        $newRules = array_map(
            fn (int|string $value): AudienceRuleData => new AudienceRuleData(
                targetType: $type,
                targetValue: is_string($value) ? $value : null,
                targetId: is_int($value) ? $value : null,
            ),
            $values,
        );

        return new self([...$this->rules, ...$newRules]);
    }
}
