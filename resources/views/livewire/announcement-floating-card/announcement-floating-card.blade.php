<div class="fi-filament-announcements-floating-card">
    @foreach ($announcements as $announcement)
        @php($theme = $themes[$announcement->id])
        @php($canClose = $announcement->is_dismissible || \Rohanadhikari\FilamentAnnouncements\Support\DismissBypass::isActive())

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
            class="fi-filament-announcements-floating-card__item {{ $theme->containerClasses }}"
        >
            <div
                x-on:mousedown="startDrag($event)"
                class="fi-filament-announcements-floating-card__row"
            >
                <div class="fi-filament-announcements-floating-card__text">
                    <p class="fi-filament-announcements-floating-card__title {{ $theme->textClasses }}">
                        {{ $announcement->title }}
                    </p>
                    @if ($announcement->description)
                        <p class="fi-filament-announcements-floating-card__description {{ $theme->textClasses }}">
                            {{ $announcement->description }}
                        </p>
                    @endif
                </div>

                @if ($canClose)
                    <button
                        type="button"
                        x-on:click.stop="visible = false"
                        wire:click="dismiss({{ $announcement->id }})"
                        aria-label="{{ __('filament-announcements::filament-announcements.floating_card.dismiss') }}"
                        class="fi-filament-announcements-floating-card__close"
                    >
                        &times;
                    </button>
                @endif
            </div>
        </div>
    @endforeach
</div>
