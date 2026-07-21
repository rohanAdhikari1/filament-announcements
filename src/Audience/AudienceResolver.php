<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Audience;

use Illuminate\Pipeline\Pipeline;
use Rohanadhikari\FilamentAnnouncements\Audience\Pipeline\AudienceResolutionContext;
use Rohanadhikari\FilamentAnnouncements\Audience\Pipeline\EvaluateExclusionRules;
use Rohanadhikari\FilamentAnnouncements\Audience\Pipeline\EvaluateInclusionRules;
use Rohanadhikari\FilamentAnnouncements\Audience\Pipeline\ShortCircuitWhenNoRules;
use Rohanadhikari\FilamentAnnouncements\Contracts\AudienceResolverContract;

final class AudienceResolver implements AudienceResolverContract
{
    public function __construct(
        private readonly Pipeline $pipeline,
    ) {}

    public function resolve(iterable $rules, mixed $recipient, array $context = []): bool
    {
        $rules = is_array($rules) ? $rules : iterator_to_array($rules);

        $result = $this->pipeline
            ->send(new AudienceResolutionContext($rules, $recipient, $context))
            ->through([
                ShortCircuitWhenNoRules::class,
                EvaluateExclusionRules::class,
                EvaluateInclusionRules::class,
            ])
            ->then(static fn (AudienceResolutionContext $context): AudienceResolutionContext => $context);

        return $result->matched;
    }
}
