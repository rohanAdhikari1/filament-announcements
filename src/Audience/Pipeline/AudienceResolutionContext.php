<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience\Pipeline;

use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

/**
 * The object threaded through the resolution pipeline. Deliberately not a
 * readonly value object like the Builder's DTOs — this is a short-lived,
 * single-use working scratchpad that each pipe stage updates in place as
 * it makes its determination, closer in spirit to an HTTP Request flowing
 * through middleware than to an immutable Product.
 */
final class AudienceResolutionContext
{
    /**
     * @param  array<int, AudienceRuleData>  $rules
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        public readonly array $rules,
        public readonly mixed $recipient,
        public readonly array $context,
        public bool $matched = false,
    ) {}

    /**
     * @return array<int, AudienceRuleData>
     */
    public function inclusionRules(): array
    {
        return array_values(array_filter(
            $this->rules,
            static fn (AudienceRuleData $rule): bool => ! $rule->isExclusion,
        ));
    }

    /**
     * @return array<int, AudienceRuleData>
     */
    public function exclusionRules(): array
    {
        return array_values(array_filter(
            $this->rules,
            static fn (AudienceRuleData $rule): bool => $rule->isExclusion,
        ));
    }
}
