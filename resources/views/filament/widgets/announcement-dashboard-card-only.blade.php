<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('filament-announcements::filament-announcements.dashboard_card.heading') }}
        </x-slot>

        <div class="fi-filament-announcements-dashboard-card__list">
            @forelse ($announcements as $announcement)
                @php($theme = $themes[$announcement->id])

                <div class="fi-filament-announcements-dashboard-card__item {{ $theme->containerClasses }}">
                    <p class="fi-filament-announcements-dashboard-card__title {{ $theme->textClasses }}">
                        {{ $announcement->title }}
                    </p>

                    @if ($announcement->description)
                        <p class="fi-filament-announcements-dashboard-card__description {{ $theme->textClasses }}">
                            {{ $announcement->description }}
                        </p>
                    @endif
                </div>
            @empty
                <p class="fi-filament-announcements-dashboard-card__empty">
                    {{ __('filament-announcements::filament-announcements.dashboard_card.empty') }}
                </p>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
