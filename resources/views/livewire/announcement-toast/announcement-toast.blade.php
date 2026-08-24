<div class="fi-filament-announcements-toast" aria-live="polite">
    @foreach ($announcements as $announcement)
        @php($theme = $themes[$announcement->id])
        @php($canClose = $announcement->is_dismissible || \Rohanadhikari\FilamentAnnouncements\Support\DismissBypass::isActive())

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
            @if ($canClose)
                x-on:transitionend="if (! visible) $wire.dismiss({{ $announcement->id }})"
            @endif
            class="fi-filament-announcements-toast__item {{ $theme->containerClasses }}"
        >
            <div class="fi-filament-announcements-toast__row">
                <div class="fi-filament-announcements-toast__text">
                    <p class="fi-filament-announcements-toast__title {{ $theme->textClasses }}">
                        {{ $announcement->title }}
                    </p>
                    @if ($announcement->description)
                        <p class="fi-filament-announcements-toast__description {{ $theme->textClasses }}">
                            {{ $announcement->description }}
                        </p>
                    @endif
                </div>

                @if ($canClose)
                    <button
                        type="button"
                        x-on:click="visible = false"
                        aria-label="{{ __('filament-announcements::filament-announcements.toast.dismiss') }}"
                        class="fi-filament-announcements-toast__close"
                    >
                        &times;
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</div>
