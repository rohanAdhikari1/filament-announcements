<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Pipeline;

use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Collection;
use Rohanadhikari\FilamentAnnouncements\Contracts\RenderPipelineContract;
use Rohanadhikari\FilamentAnnouncements\Data\RenderedAnnouncement;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;
use Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes\ApplyTheme;
use Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes\FilterByAudience;
use Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes\FilterBySchedule;
use Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes\FilterByVisibility;
use Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes\GroupByDriver;
use Rohanadhikari\FilamentAnnouncements\Pipeline\Pipes\ResolveDisplayDriver;

/**
 * Announcement -> Audience Resolver -> Visibility Resolver -> Scheduler ->
 * Theme -> Display Driver, then grouped by driver — everything after this
 * (which Blade component actually mounts, and the browser rendering it)
 * is the concern of whatever calls render(), not this class.
 *
 * Extensible via config('filament-announcements.pipeline.pipes'): the
 * pipe list is resolved from config with these six as the default, so a
 * consuming app can reorder, remove, or insert a pipe (e.g. its own
 * FilterByGeoRegion between FilterByAudience and FilterByVisibility)
 * without touching this class at all.
 */
final class AnnouncementRenderPipeline implements RenderPipelineContract
{
    /**
     * @var array<int, class-string>
     */
    private const array DEFAULT_PIPES = [
        FilterByAudience::class,
        FilterByVisibility::class,
        FilterBySchedule::class,
        ApplyTheme::class,
        ResolveDisplayDriver::class,
        GroupByDriver::class,
    ];

    public function __construct(
        private readonly Pipeline $pipeline,
        private readonly ConfigRepository $config,
    ) {}

    public function render(mixed $recipient, array $context = []): array
    {
        $candidates = $this->candidates();

        $renderContext = new RenderContext(
            recipient: $recipient,
            context: $context,
            candidates: $candidates,
        );

        $result = $this->pipeline
            ->send($renderContext)
            ->through($this->pipes())
            ->then(static fn (RenderContext $context): RenderContext => $context);

        return $result->grouped;
    }

    /**
     * @return Collection<int, Announcement>
     */
    private function candidates(): Collection
    {
        return Announcement::query()
            ->withinScheduleWindow()
            ->with(['targets', 'actions'])
            ->orderByDesc('priority_weight')
            ->orderByDesc('publish_at')
            ->get();
    }

    /**
     * @return array<int, class-string>
     */
    private function pipes(): array
    {
        /** @var array<int, class-string>|null $pipes */
        $pipes = $this->config->get('filament-announcements.pipeline.pipes');

        return $pipes ?? self::DEFAULT_PIPES;
    }
}
