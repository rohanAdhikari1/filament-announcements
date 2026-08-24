<div class="fi-filament-announcements-latest">
    @if ($announcement)
        <div class="fi-filament-announcements-latest__item {{ $theme->containerClasses }}">
            <div class="fi-filament-announcements-latest__row">
                <div class="fi-filament-announcements-latest__text">
                    <span class="fi-filament-announcements-latest__eyebrow">
                        {{ $announcement->type->getLabel() }}
                    </span>
                    <p class="fi-filament-announcements-latest__title {{ $theme->textClasses }}">
                        {{ $announcement->title }}
                    </p>
                    @if ($announcement->description)
                        <p class="fi-filament-announcements-latest__description {{ $theme->textClasses }}">
                            {{ $announcement->description }}
                        </p>
                    @endif
                </div>

                @if ($announcement->is_dismissible)
                    <button
                        type="button"
                        wire:click="dismiss({{ $announcement->id }})"
                        aria-label="{{ __('filament-announcements::filament-announcements.latest.dismiss') }}"
                        class="fi-filament-announcements-latest__close"
                    >
                        &times;
                    </button>
                @endif
            </div>

            @if ($announcement->actions->isNotEmpty())
                <div class="fi-filament-announcements-latest__actions">
                    @foreach ($announcement->actions as $action)
                        <a
                            @if ($action->url) href="{{ $action->url }}" target="_blank" rel="noopener noreferrer" @endif
                            class="fi-filament-announcements-latest__action"
                        >
                            {{ $action->label }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <p class="fi-filament-announcements-latest__empty">
            {{ __('filament-announcements::filament-announcements.latest.empty') }}
        </p>
    @endif
</div>
