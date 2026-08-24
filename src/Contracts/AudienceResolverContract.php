<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Contracts;

use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;

interface AudienceResolverContract
{
    /**
     * @param iterable<int, AudienceRuleData> $rules
     * @param array<string, mixed> $context
     */
    public function resolve(iterable $rules, mixed $recipient, array $context = []): bool;
}
