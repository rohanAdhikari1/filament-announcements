<div
    class="fi-filament-announcements-toast pointer-events-none fixed bottom-4 right-4 z-50 flex w-full max-w-sm flex-col gap-2 sm:bottom-6 sm:right-6"
    aria-live="polite"
>
    @foreach ($announcements as $announcement)
        @php($theme = $themes[$announcement->id])

        <div
            wire:key="toast-{{ $announcement->id }}"
            x-data="{ visible: false }"
            x-init="
                requestAnimationFrame(() => visible = true);
                @if (! $announcement->is_sticky)
                    setTimeout(() => visible = false, {{ $autoDismissMs }});
                @endif
            "
            x-show="visible"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-on:transitionend="if (! visible) $wire.dismiss({{ $announcement->id }})"
            class="pointer-events-auto rounded-lg border p-4 shadow-lg {{ $theme->containerClasses }}"
        >
            <div class="flex items-start gap-3">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold {{ $theme->textClasses }}">
                        {{ $announcement->title }}
                    </p>
                    @if ($announcement->description)
                        <p class="mt-1 text-sm {{ $theme->textClasses }} opacity-80">
                            {{ $announcement->description }}
                        </p>
                    @endif
                </div>

                @if ($announcement->is_dismissible)
                    <button
                        type="button"
                        x-on:click="visible = false"
                        aria-label="{{ __('filament-announcements::filament-announcements.toast.dismiss') }}"
                        class="shrink-0 rounded-full p-1 opacity-60 hover:opacity-100"
                    >
                        &times;
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</div>
