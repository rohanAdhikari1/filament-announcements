<div class="fi-filament-announcements-latest">
    @if ($announcement)
        <div class="rounded-lg border p-4 {{ $theme->containerClasses }}">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0 flex-1">
                    <span class="text-xs font-semibold uppercase tracking-wide opacity-70">
                        {{ $announcement->type->getLabel() }}
                    </span>
                    <p class="mt-1 text-base font-semibold {{ $theme->textClasses }}">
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
                        wire:click="dismiss({{ $announcement->id }})"
                        aria-label="{{ __('filament-announcements::filament-announcements.latest.dismiss') }}"
                        class="shrink-0 rounded-full p-1 opacity-60 hover:opacity-100"
                    >
                        &times;
                    </button>
                @endif
            </div>

            @if ($announcement->actions->isNotEmpty())
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($announcement->actions as $action)
                        <a
                            @if ($action->url) href="{{ $action->url }}" target="_blank" rel="noopener noreferrer" @endif
                            class="rounded-md border px-2.5 py-1 text-xs font-medium hover:opacity-80"
                        >
                            {{ $action->label }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <p class="py-6 text-center text-sm opacity-60">
            {{ __('filament-announcements::filament-announcements.latest.empty') }}
        </p>
    @endif
</div>
