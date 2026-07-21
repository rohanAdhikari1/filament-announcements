<div class="fi-filament-announcements-floating-card pointer-events-none fixed bottom-4 left-4 z-40 flex w-full max-w-xs flex-col gap-2 sm:bottom-6 sm:left-6">
    @foreach ($announcements as $announcement)
        @php($theme = $themes[$announcement->id])

        <div
            wire:key="floating-card-{{ $announcement->id }}"
            x-data="{
                visible: true,
                dragging: false,
                x: 0,
                y: 0,
                startDrag(event) {
                    this.dragging = true;
                    this.startX = event.clientX - this.x;
                    this.startY = event.clientY - this.y;
                },
                onDrag(event) {
                    if (! this.dragging) return;
                    this.x = event.clientX - this.startX;
                    this.y = event.clientY - this.startY;
                },
                endDrag() { this.dragging = false; },
            }"
            x-show="visible"
            x-on:mousemove.window="onDrag($event)"
            x-on:mouseup.window="endDrag()"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            x-bind:style="`transform: translate(${x}px, ${y}px)`"
            class="pointer-events-auto cursor-move select-none rounded-xl border p-4 shadow-xl {{ $theme->containerClasses }}"
        >
            <div
                x-on:mousedown="startDrag($event)"
                class="flex items-start gap-3"
            >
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
                        x-on:click.stop="visible = false"
                        wire:click="dismiss({{ $announcement->id }})"
                        aria-label="{{ __('filament-announcements::filament-announcements.floating_card.dismiss') }}"
                        class="shrink-0 rounded-full p-1 opacity-60 hover:opacity-100"
                    >
                        &times;
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</div>
