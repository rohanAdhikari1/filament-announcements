<div class="fi-filament-announcements-feed space-y-3">
    <div class="flex items-center gap-2">
        <select wire:model.live="typeFilter" class="fi-select rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800">
            <option value="">{{ __('filament-announcements::filament-announcements.feed.all_types') }}</option>
            @foreach (\Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType::cases() as $type)
                <option value="{{ $type->value }}">{{ $type->getLabel() }}</option>
            @endforeach
        </select>

        <select wire:model.live="priorityFilter" class="fi-select rounded-lg border-gray-300 text-sm dark:border-gray-600 dark:bg-gray-800">
            <option value="">{{ __('filament-announcements::filament-announcements.feed.all_priorities') }}</option>
            @foreach (\Rohanadhikari\FilamentAnnouncements\Enums\Priority::cases() as $priority)
                <option value="{{ $priority->value }}">{{ $priority->getLabel() }}</option>
            @endforeach
        </select>
    </div>

    @forelse ($announcements as $announcement)
        @php($theme = $themes[$announcement->id])

        <div
            wire:key="feed-announcement-{{ $announcement->id }}"
            class="rounded-lg border p-4 {{ $theme->containerClasses }}"
        >
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold {{ $theme->textClasses }}">
                        {{ $announcement->title }}
                    </p>

                    @if ($announcement->description)
                        <p class="mt-1 text-sm {{ $theme->textClasses }} opacity-80">
                            {{ $announcement->description }}
                        </p>
                    @endif

                    <p class="mt-2 text-xs opacity-60">
                        {{ $announcement->type->getLabel() }} &middot; {{ $announcement->priority->getLabel() }}
                        @if ($announcement->publish_at)
                            &middot; {{ $announcement->publish_at->diffForHumans() }}
                        @endif
                    </p>
                </div>

                @if ($announcement->is_dismissible)
                    <button
                        type="button"
                        wire:click="dismiss({{ $announcement->id }})"
                        aria-label="{{ __('filament-announcements::filament-announcements.feed.dismiss') }}"
                        class="shrink-0 rounded-full p-1 opacity-60 hover:opacity-100"
                    >
                        &times;
                    </button>
                @endif
            </div>

            @if ($announcement->actions->isNotEmpty())
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($announcement->actions as $action)
                        <a
                            @if ($action->url) href="{{ $action->url }}" target="_blank" rel="noopener noreferrer" @endif
                            wire:click="markRead({{ $announcement->id }})"
                            class="rounded-md border px-2.5 py-1 text-xs font-medium hover:opacity-80"
                        >
                            {{ $action->label }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <p class="py-8 text-center text-sm opacity-60">
            {{ __('filament-announcements::filament-announcements.feed.empty') }}
        </p>
    @endforelse

    @if ($hasMore)
        <button
            type="button"
            wire:click="loadMore"
            class="w-full rounded-lg border border-dashed py-2 text-sm opacity-70 hover:opacity-100"
        >
            {{ __('filament-announcements::filament-announcements.feed.load_more') }}
        </button>
    @endif
</div>
