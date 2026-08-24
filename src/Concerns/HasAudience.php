<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Concerns;

use Illuminate\Support\Collection;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * Audience rules live directly on the announcement row (the `audience`
 * JSON column) rather than a relational announcement_targets table —
 * each row is a plain {type, value, id, exclude} tuple resolved through
 * AudienceResolverManager by its `type` string key, the same "class
 * target, like middleware" mechanism a consuming app extends via
 * AudienceResolverManager::extend() without needing a migration.
 *
 * @mixin Announcement
 */
trait HasAudience
{
    /**
     * @return Collection<int, AudienceRuleData>
     */
    public function audienceRules(): Collection
    {
        return collect($this->audience ?? [])->map(
            fn (array $rule): AudienceRuleData => new AudienceRuleData(
                targetType: $rule['type'],
                targetValue: $rule['value'] ?? null,
                targetId: $rule['id'] ?? null,
                isExclusion: $rule['exclude'] ?? false,
            ),
        );
    }
}
