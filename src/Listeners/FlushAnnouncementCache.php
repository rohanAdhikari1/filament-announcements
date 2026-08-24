<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Listeners;

use Illuminate\Cache\TaggableStore;
use Illuminate\Contracts\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Cache;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementCreated;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementDeleted;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementExpired;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementPublished;
use Rohanadhikari\FilamentAnnouncements\Events\AnnouncementUpdated;

final class FlushAnnouncementCache
{
    private const string CACHE_TAG = 'filament-announcements';

    public function __construct(
        private readonly ConfigRepository $config,
    ) {}

    public function handle(
        AnnouncementCreated|AnnouncementPublished|AnnouncementExpired|AnnouncementDeleted|AnnouncementUpdated $event,
    ): void {
        if (!$this->config->get('filament-announcements.cache.enabled', true)) {
            return;
        }

        $store = Cache::store($this->config->get('filament-announcements.cache.store'));

        if ($store->getStore() instanceof TaggableStore) {
            $store->tags([self::CACHE_TAG])->flush();
        }
    }
}
