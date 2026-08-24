<div class="fi-filament-announcements-bell" x-data x-on:click.outside="$wire.open = false">
    <button
        type="button"
        wire:click="toggle"
        aria-label="{{ __('filament-announcements::filament-announcements.notification_bell.toggle') }}"
        class="fi-filament-announcements-bell__trigger"
    >
        <span aria-hidden="true">&#128276;</span>

        @if ($unreadCount > 0)
            <span class="fi-filament-announcements-bell__badge">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    @if ($open)
        <div class="fi-filament-announcements-bell__panel">
            <div class="fi-filament-announcements-bell__header">
                <span class="fi-filament-announcements-bell__header-title">
                    {{ __('filament-announcements::filament-announcements.notification_bell.title') }}
                </span>

                @if ($unreadCount > 0)
                    <button type="button" wire:click="markAllRead" class="fi-filament-announcements-bell__mark-all">
                        {{ __('filament-announcements::filament-announcements.notification_bell.mark_all_read') }}
                    </button>
                @endif
            </div>

            <div class="fi-filament-announcements-bell__list">
                @forelse ($announcements as $announcement)
                    @php($theme = $themes[$announcement->id])

                    <div
                        wire:key="notification-bell-{{ $announcement->id }}"
                        wire:click="markRead({{ $announcement->id }})"
                        class="fi-filament-announcements-bell__item {{ $theme->containerClasses }}"
                    >
                        <p class="fi-filament-announcements-bell__item-title {{ $theme->textClasses }}">
                            {{ $announcement->title }}
                        </p>
                        <p class="fi-filament-announcements-bell__item-meta">
                            {{ $announcement->type->getLabel() }}
                        </p>
                    </div>
                @empty
                    <p class="fi-filament-announcements-bell__empty">
                        {{ __('filament-announcements::filament-announcements.notification_bell.empty') }}
                    </p>
                @endforelse
            </div>
        </div>
    @endif
</div>
