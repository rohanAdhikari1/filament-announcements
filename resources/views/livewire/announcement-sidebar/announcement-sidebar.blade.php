<div class="fi-filament-announcements-sidebar">
    @forelse ($announcements as $announcement)
        @php($theme = $themes[$announcement->id])

        <div
            wire:key="sidebar-announcement-{{ $announcement->id }}"
            class="fi-filament-announcements-sidebar__item {{ $theme->containerClasses }}"
        >
            <p class="fi-filament-announcements-sidebar__title {{ $theme->textClasses }}">
                {{ $announcement->title }}
            </p>
            <p class="fi-filament-announcements-sidebar__meta">
                {{ $announcement->type->getLabel() }}
            </p>
        </div>
    @empty
        <p class="fi-filament-announcements-sidebar__empty">
            {{ __('filament-announcements::filament-announcements.sidebar.empty') }}
        </p>
    @endforelse
</div>
