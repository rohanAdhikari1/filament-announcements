<div class="fi-filament-announcements-modal">
    @if ($announcement)
        @php($canClose = $announcement->is_dismissible || \Rohanadhikari\FilamentAnnouncements\Support\DismissBypass::isActive())
        <div
            x-data="{ open: @entangle('open') }"
            x-show="open"
            @if ($canClose)
                x-on:keydown.escape.window="if (true) { open = false; $wire.dismiss({{ $announcement->id }}) }"
            @endif
            class="fi-filament-announcements-modal__overlay-container"
            style="display: none;"
        >
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fi-filament-announcements-modal__backdrop"
                @if ($canClose)
                    x-on:click="open = false; $wire.dismiss({{ $announcement->id }})"
                @endif
            ></div>

            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                role="dialog"
                aria-modal="true"
                aria-labelledby="filament-announcements-modal-title-{{ $announcement->id }}"
                class="fi-filament-announcements-modal__panel {{ $theme->containerClasses }}"
            >
                @if ($canClose)
                    <button
                        type="button"
                        x-on:click="open = false"
                        wire:click="dismiss({{ $announcement->id }})"
                        aria-label="{{ __('filament-announcements::filament-announcements.modal.dismiss') }}"
                        class="fi-filament-announcements-modal__close"
                    >
                        &times;
                    </button>
                @endif

                <p id="filament-announcements-modal-title-{{ $announcement->id }}" class="fi-filament-announcements-modal__title {{ $theme->textClasses }}">
                    {{ $announcement->title }}
                </p>

                @if ($announcement->description)
                    <p class="fi-filament-announcements-modal__description {{ $theme->textClasses }}">
                        {{ $announcement->description }}
                    </p>
                @endif

                @if ($announcement->actions->isNotEmpty())
                    <div class="fi-filament-announcements-modal__actions">
                        @foreach ($announcement->actions as $action)
                            @if ($action->action_type->value === 'accept')
                                <button
                                    type="button"
                                    x-on:click="open = false"
                                    wire:click="accept({{ $announcement->id }}, {{ $action->id }})"
                                    class="fi-filament-announcements-modal__action fi-filament-announcements-modal__action--accept"
                                >
                                    {{ $action->label }}
                                </button>
                            @elseif ($action->action_type->value === 'reject')
                                <button
                                    type="button"
                                    x-on:click="open = false"
                                    wire:click="reject({{ $announcement->id }}, {{ $action->id }})"
                                    class="fi-filament-announcements-modal__action fi-filament-announcements-modal__action--reject"
                                >
                                    {{ $action->label }}
                                </button>
                            @else
                                <a
                                    @if ($action->url) href="{{ $action->url }}" target="_blank" rel="noopener noreferrer" @endif
                                    class="fi-filament-announcements-modal__action fi-filament-announcements-modal__action--link"
                                >
                                    {{ $action->label }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
