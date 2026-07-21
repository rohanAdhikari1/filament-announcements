<div class="fi-filament-announcements-sidebar space-y-2 px-2 py-3">
    @forelse ($announcements as $announcement)
        @php($theme = $themes[$announcement->id])

        <div
            wire:key="sidebar-announcement-{{ $announcement->id }}"
            class="rounded-md border px-2.5 py-2 text-xs {{ $theme->containerClasses }}"
        >
            <p class="truncate font-medium {{ $theme->textClasses }}">
                {{ $announcement->title }}
            </p>
            <p class="mt-0.5 truncate opacity-60">
                {{ $announcement->type->getLabel() }}
            </p>
        </div>
    @empty
        <p class="px-1 text-xs opacity-50">
            {{ __('filament-announcements::filament-announcements.sidebar.empty') }}
        </p>
    @endforelse
</div>
