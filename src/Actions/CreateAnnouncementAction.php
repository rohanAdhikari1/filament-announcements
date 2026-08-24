<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Actions;

use Closure;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Rohanadhikari\FilamentAnnouncements\Data\ActionData;
use Rohanadhikari\FilamentAnnouncements\Data\AnnouncementData;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\ShowStrategy;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class CreateAnnouncementAction
{
    public function handle(AnnouncementData $data): Announcement
    {
        $this->guardVisibilityCondition($data->visibilityCondition);

        return DB::transaction(function () use ($data): Announcement {
            $announcement = Announcement::create([
                'type' => $data->type ?? AnnouncementType::from(
                    config('filament-announcements.defaults.type', AnnouncementType::Announcement->value),
                ),
                'priority' => $data->priority ?? Priority::from(
                    config('filament-announcements.defaults.priority', Priority::Medium->value),
                ),
                'status' => Status::Draft,
                'title' => $data->title,
                'slug' => $data->slug ?? $data->title,
                'description' => $data->description,
                'content' => $data->content,
                'driver' => $data->driver ?? Driver::from(
                    config('filament-announcements.defaults.driver', Driver::Banner->value),
                ),
                'icon' => $data->icon,
                'color' => $data->color,
                'theme' => $data->theme,
                'layout' => $data->layout,
                'animation' => $data->animation,
                'position' => $data->position,
                'is_sticky' => $data->isSticky,
                'is_dismissible' => $data->isDismissible,
                'publish_at' => $data->schedule?->publishAt,
                'expire_at' => $data->schedule?->expireAt,
                'timezone' => $data->schedule?->timezone,
                'show_strategy' => $data->schedule?->showStrategy ?? ShowStrategy::Always,
                'min_version' => $data->schedule?->minVersion,
                'audience' => array_map(
                    fn($rule): array => [
                        'type' => $rule->targetType,
                        'value' => $rule->targetValue,
                        'id' => $rule->targetId,
                        'exclude' => $rule->isExclusion,
                    ],
                    $data->audienceRules,
                ),
            ]);

            foreach ($data->actions as $action) {
                $this->createAction($announcement, $action);
            }

            return $announcement->fresh(['actions']) ?? $announcement;
        });
    }

    private function createAction(Announcement $announcement, ActionData $action): void
    {
        $announcement->actions()->create([
            'label' => $action->label,
            'action_type' => $action->actionType,
            'url' => $action->url,
            'handler' => $action->handler,
            'color' => $action->color,
            'icon' => $action->icon,
            'sort_order' => $action->sortOrder,
            'requires_confirmation' => $action->requiresConfirmation,
            'meta' => $action->meta,
        ]);
    }

    private function guardVisibilityCondition(Closure|bool|null $condition): void
    {
        if ($condition === null || $condition === true) {
            return;
        }

        if ($condition instanceof Closure) {
            throw new InvalidArgumentException(
                'AnnouncementBuilder::visible() with a Closure cannot be persisted by CreateAnnouncementAction — '
                    . 'a saved Announcement row has no column to store arbitrary PHP callables in. Register a named '
                    . 'condition through VisibilityConditionManager/config(\'filament-announcements.visibility.conditions\') '
                    . 'instead, or build the announcement without ->save() and persist it yourself.',
            );
        }

        throw new InvalidArgumentException(
            'AnnouncementBuilder::visible(false) cannot be persisted by CreateAnnouncementAction — there is no '
                . 'column representing "never visible" independently of status/schedule. Leave the announcement in '
                . 'Draft status instead, or omit ->visible() entirely.',
        );
    }
}
