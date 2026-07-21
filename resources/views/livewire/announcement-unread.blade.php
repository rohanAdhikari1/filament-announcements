<div class="fi-filament-announcements-unread relative" x-data x-on:click.outside="$wire.open = false">
    <button
        type="button"
        wire:click="toggle"
        aria-label="{{ __('filament-announcements::filament-announcements.unread.toggle') }}"
        class="relative rounded-full p-2 hover:bg-gray-100 dark:hover:bg-gray-800"
    >
        <span aria-hidden="true">&#128276;</span>

        @if ($unreadCount > 0)
            <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-danger-500 px-1 text-[10px] font-semibold text-white">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    @if ($open)
        <div class="absolute right-0 z-10 mt-2 w-80 rounded-lg border bg-white shadow-lg dark:border-gray-700 dark:bg-gray-900">
            <div class="flex items-center justify-between border-b px-3 py-2 dark:border-gray-700">
                <span class="text-sm font-semibold">
                    {{ __('filament-announcements::filament-announcements.unread.title') }}
                </span>

                @if ($unreadCount > 0)
                    <button type="button" wire:click="markAllRead" class="text-xs opacity-70 hover:opacity-100">
                        {{ __('filament-announcements::filament-announcements.unread.mark_all_read') }}
                    </button>
                @endif
            </div>

            <div class="max-h-96 space-y-1 overflow-y-auto p-2">
                @forelse ($announcements as $announcement)
                    @php($theme = $themes[$announcement->id])

                    <div
                        wire:key="unread-announcement-{{ $announcement->id }}"
                        wire:click="markRead({{ $announcement->id }})"
                        class="cursor-pointer rounded-md border px-2.5 py-2 text-xs {{ $theme->containerClasses }}"
                    >
                        <p class="truncate font-medium {{ $theme->textClasses }}">
                            {{ $announcement->title }}
                        </p>
                        <p class="mt-0.5 truncate opacity-60">
                            {{ $announcement->type->getLabel() }}
                        </p>
                    </div>
                @empty
                    <p class="px-2 py-4 text-center text-xs opacity-50">
                        {{ __('filament-announcements::filament-announcements.unread.empty') }}
                    </p>
                @endforelse
            </div>
        </div>
    @endif
</div>
