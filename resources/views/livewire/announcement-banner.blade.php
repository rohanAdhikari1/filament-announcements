<div class="fi-filament-announcements-banner">
    @foreach ($announcements as $announcement)
        @php($theme = $themes[$announcement->id])

        <div
            wire:key="banner-{{ $announcement->id }}"
            x-data="{ visible: true }"
            x-show="visible"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 max-h-40"
            x-transition:leave-end="opacity-0 max-h-0"
            class="w-full border-b px-4 py-3 sm:px-6 {{ $theme->containerClasses }}"
        >
            <div class="mx-auto flex max-w-7xl flex-col items-start gap-2 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                <div class="flex min-w-0 flex-1 items-start gap-3">
                    @if ($announcement->icon)
                        <span class="mt-0.5 shrink-0 opacity-80" aria-hidden="true">
                            <x-dynamic-component :component="$announcement->icon" class="h-5 w-5" />
                        </span>
                    @endif

                    <div class="min-w-0">
                        <p class="text-sm font-semibold {{ $theme->textClasses }}">
                            {{ $announcement->title }}
                        </p>
                        @if ($announcement->description)
                            <p class="mt-0.5 text-sm {{ $theme->textClasses }} opacity-80">
                                {{ $announcement->description }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2 self-end sm:self-auto">
                    @foreach ($announcement->actions as $action)
                        <a
                            @if ($action->url) href="{{ $action->url }}" target="_blank" rel="noopener noreferrer" @endif
                            wire:click="click({{ $announcement->id }}, {{ $action->id }})"
                            @if ($action->requires_confirmation) wire:confirm="{{ __('filament-announcements::filament-announcements.banner.confirm') }}" @endif
                            class="whitespace-nowrap rounded-md border px-2.5 py-1 text-xs font-medium hover:opacity-80"
                        >
                            {{ $action->label }}
                        </a>
                    @endforeach

                    @if ($announcement->is_dismissible)
                        <button
                            type="button"
                            x-on:click="visible = false"
                            wire:click="dismiss({{ $announcement->id }})"
                            aria-label="{{ __('filament-announcements::filament-announcements.banner.dismiss') }}"
                            class="shrink-0 rounded-full p-1 opacity-60 hover:opacity-100"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
