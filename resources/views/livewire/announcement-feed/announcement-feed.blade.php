<div class="fi-filament-announcements-feed">
    <div class="fi-filament-announcements-feed__filters">
        <select wire:model.live="typeFilter" class="fi-filament-announcements-feed__select">
            <option value="">{{ __('filament-announcements::filament-announcements.feed.all_types') }}</option>
            @foreach (\Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType::cases() as $type)
                <option value="{{ $type->value }}">{{ $type->getLabel() }}</option>
            @endforeach
        </select>

        <select wire:model.live="priorityFilter" class="fi-filament-announcements-feed__select">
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
            class="fi-filament-announcements-feed__item {{ $theme->containerClasses }}"
        >
            <div class="fi-filament-announcements-feed__row">
                <div class="fi-filament-announcements-feed__text">
                    <p class="fi-filament-announcements-feed__title {{ $theme->textClasses }}">
                        {{ $announcement->title }}
                    </p>

                    @if ($announcement->description)
                        <p class="fi-filament-announcements-feed__description {{ $theme->textClasses }}">
                            {{ $announcement->description }}
                        </p>
                    @endif

                    <p class="fi-filament-announcements-feed__meta">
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
                        class="fi-filament-announcements-feed__close"
                    >
                        &times;
                    </button>
                @endif
            </div>

            @if ($announcement->actions->isNotEmpty())
                <div class="fi-filament-announcements-feed__actions">
                    @foreach ($announcement->actions as $action)
                        <a
                            @if ($action->url) href="{{ $action->url }}" target="_blank" rel="noopener noreferrer" @endif
                            wire:click="markRead({{ $announcement->id }})"
                            class="fi-filament-announcements-feed__action"
                        >
                            {{ $action->label }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <p class="fi-filament-announcements-feed__empty">
            {{ __('filament-announcements::filament-announcements.feed.empty') }}
        </p>
    @endforelse

    @if ($hasMore)
        <button
            type="button"
            wire:click="loadMore"
            class="fi-filament-announcements-feed__load-more"
        >
            {{ __('filament-announcements::filament-announcements.feed.load_more') }}
        </button>
    @endif
</div>
