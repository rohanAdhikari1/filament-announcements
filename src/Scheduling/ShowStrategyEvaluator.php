<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Scheduling;

use Rohanadhikari\FilamentAnnouncements\Contracts\TrackingRepositoryContract;
use Rohanadhikari\FilamentAnnouncements\Enums\ShowStrategy;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * The schema only tracks "has this recipient read/dismissed this
 * announcement, ever" (announcement_reads/announcement_dismissals are
 * upserted by (announcement_id, user_id), not by session or login), so
 * PerLogin and PerSession are honestly implemented as an alias for Once
 * here rather than faking precision the data can't actually support.
 * Once/Always are exact. PerVersion is a real, exact eligibility gate —
 * min_version compared against a caller-supplied app_version in context
 * — but it is eligibility ("is this version new enough"), not "has this
 * exact version been shown before", since there is no version_shown
 * column to check the latter against.
 */
final class ShowStrategyEvaluator
{
    public function __construct(
        private readonly TrackingRepositoryContract $tracking,
    ) {}

    /**
     * @param  array<string, mixed>  $context
     */
    public function shouldShow(Announcement $announcement, mixed $recipient, array $context = []): bool
    {
        return match ($announcement->show_strategy) {
            ShowStrategy::Always => true,
            ShowStrategy::Once, ShowStrategy::PerLogin, ShowStrategy::PerSession => $this->notYetActedOn($announcement, $recipient),
            ShowStrategy::PerVersion => $this->versionEligible($announcement, $context),
        };
    }

    private function notYetActedOn(Announcement $announcement, mixed $recipient): bool
    {
        if ($this->tracking->hasRead($announcement, $recipient)) {
            return false;
        }

        return ! $this->tracking->hasDismissed($announcement, $recipient);
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function versionEligible(Announcement $announcement, array $context): bool
    {
        if ($announcement->min_version === null) {
            return true;
        }

        $currentVersion = $context['app_version'] ?? null;

        // Can't evaluate without knowing the recipient's version — default
        // to showing it rather than silently hiding it.
        if ($currentVersion === null) {
            return true;
        }

        return version_compare((string) $currentVersion, $announcement->min_version, '>=');
    }
}
