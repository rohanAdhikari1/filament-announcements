<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('filament-announcements::filament-announcements.dashboard_card.heading') }}
        </x-slot>

        <div class="space-y-3">
            @forelse ($announcements as $announcement)
                @php($theme = $themes[$announcement->id])

                <div class="rounded-lg border p-3 {{ $theme->containerClasses }}">
                    <p class="text-sm font-semibold {{ $theme->textClasses }}">
                        {{ $announcement->title }}
                    </p>

                    @if ($announcement->description)
                        <p class="mt-1 text-xs {{ $theme->textClasses }} opacity-80">
                            {{ $announcement->description }}
                        </p>
                    @endif
                </div>
            @empty
                <p class="py-4 text-center text-sm opacity-60">
                    {{ __('filament-announcements::filament-announcements.dashboard_card.empty') }}
                </p>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
