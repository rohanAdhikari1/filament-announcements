<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Support;

use Illuminate\Cache\TaggableStore;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Rohanadhikari\FilamentAnnouncements\Contracts\AudienceResolverContract;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Models\AnnouncementDismissal;

final class VisibleAnnouncementsResolver
{
    private const string CACHE_TAG = 'filament-announcements';

    public function __construct(
        private readonly AudienceResolverContract $audienceResolver,
        private readonly ConfigRepository $config,
    ) {}

    /**
     * @param array<string, mixed> $context
     *
     * @return Collection<int, Announcement>
     */
    public function resolve(
        mixed $recipient,
        array $context = [],
        ?Driver $driver = null,
        ?string $position = null,
        bool $excludeDismissed = false,
        ?int $limit = null,
    ): Collection {
        $candidates = $this->candidates($driver, $position);

        if ($excludeDismissed && $this->recipientId($recipient) !== null) {
            $dismissedIds = AnnouncementDismissal::query()
                ->where('user_id', $this->recipientId($recipient))
                ->whereIn('announcement_id', $candidates->pluck('id'))
                ->pluck('announcement_id');

            $candidates = $candidates->reject(
                fn(Announcement $announcement): bool => $dismissedIds->contains($announcement->id),
            );
        }

        $visible = $candidates->filter(
            fn(Announcement $announcement): bool => $this->audienceResolver->resolve(
                $announcement->audienceRules(),
                $recipient,
                $context,
            ),
        )->values();

        return $limit !== null ? $visible->take($limit)->values() : $visible;
    }

    /**
     * @return Collection<int, Announcement>
     */
    private function candidates(?Driver $driver, ?string $position): Collection
    {
        if (!$this->config->get('filament-announcements.cache.enabled', true)) {
            return $this->queryCandidates($driver, $position);
        }

        $store = Cache::store($this->config->get('filament-announcements.cache.store'));
        $ttl = (int) $this->config->get('filament-announcements.cache.ttl', 300);
        $key = $this->cacheKey($driver, $position);

        $repository = $store->getStore() instanceof TaggableStore
            ? $store->tags([self::CACHE_TAG])
            : $store;

        /** @var array<int, array<string, mixed>> $rows */
        $rows = $repository->remember($key, $ttl, fn(): array => $this->serializeCandidates($driver, $position));

        return $this->hydrate($rows);
    }

    /**
     * @return Collection<int, Announcement>
     */
    private function queryCandidates(?Driver $driver, ?string $position): Collection
    {
        $query = Announcement::query()
            ->withinScheduleWindow()
            ->orderByDesc('priority_weight')
            ->orderByDesc('publish_at');

        if ($driver !== null) {
            $query->where('driver', $driver);
        }

        if ($position !== null) {
            // A null `position` column means "use the driver's own
            // default" — only relevant to include here when the
            // requested position IS that driver's default, otherwise an
            // unset position can never mean this particular zone.
            $query->where(function ($query) use ($driver, $position): void {
                $query->where('position', $position);

                if ($driver?->defaultPosition() === $position) {
                    $query->orWhereNull('position');
                }
            });
        }

        return $query->get();
    }

    /**
     * Caching full Eloquent model instances means the cache store has to
     * serialize/unserialize real PHP objects — reliable on the array
     * driver (no real serialization), but not on drivers that actually
     * serialize (file/database/redis), where it can surface as
     * `__PHP_Incomplete_Class` on read if the autoloader hasn't resolved
     * a class by the time unserialize() runs. Caching plain attribute
     * arrays instead, and reconstructing model instances from them via
     * newFromBuilder() in hydrate(), sidesteps that entirely — only
     * scalars ever cross the cache boundary.
     *
     * @return array<int, array<string, mixed>>
     */
    private function serializeCandidates(?Driver $driver, ?string $position): array
    {
        return $this->queryCandidates($driver, $position)
            ->map(fn(Announcement $announcement): array => $announcement->getAttributes())
            ->all();
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     *
     * @return Collection<int, Announcement>
     */
    private function hydrate(array $rows): Collection
    {
        return collect($rows)->map(
            fn(array $attributes): Announcement => (new Announcement)->newFromBuilder($attributes),
        );
    }

    private function cacheKey(?Driver $driver, ?string $position): string
    {
        $prefix = (string) $this->config->get('filament-announcements.cache.prefix', 'filament-announcements');

        return $prefix . ':candidates:' . ($driver?->value ?? 'all') . ':' . ($position ?? 'all');
    }

    private function recipientId(mixed $recipient): int|string|null
    {
        if (!is_object($recipient)) {
            return null;
        }

        if (method_exists($recipient, 'getKey')) {
            return $recipient->getKey();
        }

        return $recipient->id ?? null;
    }
}
