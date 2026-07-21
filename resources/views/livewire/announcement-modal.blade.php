<div class="fi-filament-announcements-modal">
    @if ($announcement)
        <div
            x-data="{ open: @entangle('open') }"
            x-show="open"
            x-on:keydown.escape.window="if ({{ $announcement->is_dismissible ? 'true' : 'false' }}) { open = false; $wire.dismiss({{ $announcement->id }}) }"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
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
                class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm dark:bg-gray-950/70"
                @if ($announcement->is_dismissible)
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
                class="relative w-full max-w-md rounded-xl border p-6 shadow-xl {{ $theme->containerClasses }}"
            >
                @if ($announcement->is_dismissible)
                    <button
                        type="button"
                        x-on:click="open = false"
                        wire:click="dismiss({{ $announcement->id }})"
                        aria-label="{{ __('filament-announcements::filament-announcements.modal.dismiss') }}"
                        class="absolute right-4 top-4 rounded-full p-1 opacity-60 hover:opacity-100"
                    >
                        &times;
                    </button>
                @endif

                <p id="filament-announcements-modal-title-{{ $announcement->id }}" class="pr-6 text-lg font-semibold {{ $theme->textClasses }}">
                    {{ $announcement->title }}
                </p>

                @if ($announcement->description)
                    <p class="mt-2 text-sm {{ $theme->textClasses }} opacity-80">
                        {{ $announcement->description }}
                    </p>
                @endif

                @if ($announcement->actions->isNotEmpty())
                    <div class="mt-6 flex flex-wrap justify-end gap-2">
                        @foreach ($announcement->actions as $action)
                            @if ($action->action_type->value === 'accept')
                                <button
                                    type="button"
                                    x-on:click="open = false"
                                    wire:click="accept({{ $announcement->id }}, {{ $action->id }})"
                                    class="rounded-md bg-primary-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-primary-500"
                                >
                                    {{ $action->label }}
                                </button>
                            @elseif ($action->action_type->value === 'reject')
                                <button
                                    type="button"
                                    x-on:click="open = false"
                                    wire:click="reject({{ $announcement->id }}, {{ $action->id }})"
                                    class="rounded-md border px-3 py-1.5 text-sm font-medium hover:opacity-80"
                                >
                                    {{ $action->label }}
                                </button>
                            @else
                                <a
                                    @if ($action->url) href="{{ $action->url }}" target="_blank" rel="noopener noreferrer" @endif
                                    class="rounded-md border px-3 py-1.5 text-sm font-medium hover:opacity-80"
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
