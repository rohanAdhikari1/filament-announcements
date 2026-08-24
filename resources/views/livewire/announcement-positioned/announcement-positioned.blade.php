<div class="fi-filament-announcements-positioned">
    @foreach ($announcements as $announcement)
        @php($theme = $themes[$announcement->id])
        @php($compact = $announcement->layout?->value === 'inline')
        @php($canClose = $announcement->is_dismissible || \Rohanadhikari\FilamentAnnouncements\Support\DismissBypass::isActive())

        <div
            wire:key="positioned-{{ $announcement->id }}"
            x-data="{ visible: true }"
            x-show="visible"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 max-h-40"
            x-transition:leave-end="opacity-0 max-h-0"
            class="fi-filament-announcements-positioned__item {{ $compact ? 'fi-filament-announcements-positioned__item--compact' : 'fi-filament-announcements-positioned__item--full' }} {{ $theme->containerClasses }}"
        >
            @if ($compact)
                @if ($announcement->icon)
                    <span class="fi-filament-announcements-positioned__icon--compact" aria-hidden="true">
                        <x-dynamic-component :component="$announcement->icon" />
                    </span>
                @endif

                <span class="fi-filament-announcements-positioned__title--compact {{ $theme->textClasses }}">
                    {{ $announcement->title }}
                </span>

                @if ($canClose)
                    <button
                        type="button"
                        x-on:click="visible = false"
                        wire:click="dismiss({{ $announcement->id }})"
                        aria-label="{{ __('filament-announcements::filament-announcements.positioned.dismiss') }}"
                        class="fi-filament-announcements-positioned__close"
                    >
                        &times;
                    </button>
                @endif
            @else
                <div class="fi-filament-announcements-positioned__row">
                    <div class="fi-filament-announcements-positioned__content">
                        @if ($announcement->icon)
                            <span class="fi-filament-announcements-positioned__icon" aria-hidden="true">
                                <x-dynamic-component :component="$announcement->icon" />
                            </span>
                        @endif

                        <div class="fi-filament-announcements-positioned__text">
                            <p class="fi-filament-announcements-positioned__title {{ $theme->textClasses }}">
                                {{ $announcement->title }}
                            </p>
                            @if ($announcement->description)
                                <p class="fi-filament-announcements-positioned__description {{ $theme->textClasses }}">
                                    {{ $announcement->description }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="fi-filament-announcements-positioned__actions">
                        @foreach ($announcement->actions as $action)
                            <a
                                @if ($action->url) href="{{ $action->url }}" target="_blank" rel="noopener noreferrer" @endif
                                wire:click="click({{ $announcement->id }}, {{ $action->id }})"
                                @if ($action->requires_confirmation) wire:confirm="{{ __('filament-announcements::filament-announcements.positioned.confirm') }}" @endif
                                class="fi-filament-announcements-positioned__action"
                            >
                                {{ $action->label }}
                            </a>
                        @endforeach

                        @if ($canClose)
                            <button
                                type="button"
                                x-on:click="visible = false"
                                wire:click="dismiss({{ $announcement->id }})"
                                aria-label="{{ __('filament-announcements::filament-announcements.positioned.dismiss') }}"
                                class="fi-filament-announcements-positioned__close"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="fi-filament-announcements-positioned__close-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    @endforeach
</div>
