<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Support;

use Illuminate\Support\Collection;
use Rohanadhikari\FilamentAnnouncements\Contracts\AudienceResolverContract;
use Rohanadhikari\FilamentAnnouncements\Data\AudienceRuleData;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * The one place that combines "is it within its schedule window"
 * (Announcement::withinScheduleWindow(), from the model's own HasSchedule
 * concern) with "does it target this recipient" (AudienceResolverContract)
 * into "should this recipient see it right now". Every widget in this
 * phase goes through here rather than repeating that combination itself.
 *
 * This deliberately is not the full render pipeline described back in the
 * original architecture doc (no FilterByStatus/FilterBySchedule/... pipes,
 * no per-request cache layer) — it is the minimum shared logic six widgets
 * actually need, kept honest about that scope rather than pretending to
 * be more than it is.
 */
final class VisibleAnnouncementsResolver
{
    public function __construct(
        private readonly AudienceResolverContract $audienceResolver,
    ) {}

    /**
     * @param  array<string, mixed>  $context
     * @return Collection<int, Announcement>
     */
    public function resolve(
        mixed $recipient,
        array $context = [],
        ?Driver $driver = null,
        bool $excludeDismissed = false,
        ?int $limit = null,
    ): Collection {
        $query = Announcement::query()
            ->withinScheduleWindow()
            ->with(['targets'])
            ->orderByDesc('priority_weight')
            ->orderByDesc('publish_at');

        if ($driver !== null) {
            $query->where('driver', $driver);
        }

        if ($excludeDismissed && $this->recipientId($recipient) !== null) {
            $query->whereDoesntHave(
                'dismissals',
                fn ($dismissals) => $dismissals->where('user_id', $this->recipientId($recipient)),
            );
        }

        // Over-fetch before the in-PHP audience filter below, since a
        // straight SQL LIMIT can't yet account for rows that will be
        // dropped once each candidate is checked against its rules.
        if ($limit !== null) {
            $query->limit($limit * 3 + 10);
        }

        $visible = $query->get()->filter(function (Announcement $announcement) use ($recipient, $context): bool {
            $rules = $announcement->targets->map(
                fn ($target): AudienceRuleData => new AudienceRuleData(
                    targetType: $target->target_type,
                    targetValue: $target->target_value,
                    targetId: $target->target_id,
                    isExclusion: $target->is_exclusion,
                ),
            );

            return $this->audienceResolver->resolve($rules, $recipient, $context);
        })->values();

        return $limit !== null ? $visible->take($limit)->values() : $visible;
    }

    private function recipientId(mixed $recipient): int|string|null
    {
        if (! is_object($recipient)) {
            return null;
        }

        if (method_exists($recipient, 'getKey')) {
            return $recipient->getKey();
        }

        return $recipient->id ?? null;
    }
}
