<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('filament-announcements::filament-announcements.statistics.heading') }}
        </x-slot>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            <div>
                <p class="text-xs opacity-60">{{ __('filament-announcements::filament-announcements.statistics.published') }}</p>
                <p class="text-2xl font-semibold">{{ $totalPublished }}</p>
            </div>
            <div>
                <p class="text-xs opacity-60">{{ __('filament-announcements::filament-announcements.statistics.views') }}</p>
                <p class="text-2xl font-semibold">{{ $totalViews }}</p>
            </div>
            <div>
                <p class="text-xs opacity-60">{{ __('filament-announcements::filament-announcements.statistics.reads') }}</p>
                <p class="text-2xl font-semibold">{{ $totalReads }}</p>
            </div>
            <div>
                <p class="text-xs opacity-60">{{ __('filament-announcements::filament-announcements.statistics.read_rate') }}</p>
                <p class="text-2xl font-semibold">{{ $readRate }}%</p>
            </div>
            <div>
                <p class="text-xs opacity-60">{{ __('filament-announcements::filament-announcements.statistics.dismissal_rate') }}</p>
                <p class="text-2xl font-semibold">{{ $dismissalRate }}%</p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <p class="mb-2 text-sm font-semibold">{{ __('filament-announcements::filament-announcements.statistics.by_type') }}</p>
                <div class="space-y-1">
                    @forelse ($byType as $row)
                        <div class="flex items-center justify-between text-sm">
                            <span class="opacity-80">{{ $row['label'] }}</span>
                            <span class="font-medium">{{ $row['count'] }}</span>
                        </div>
                    @empty
                        <p class="text-sm opacity-50">{{ __('filament-announcements::filament-announcements.statistics.empty') }}</p>
                    @endforelse
                </div>
            </div>

            <div>
                <p class="mb-2 text-sm font-semibold">{{ __('filament-announcements::filament-announcements.statistics.by_priority') }}</p>
                <div class="space-y-1">
                    @forelse ($byPriority as $row)
                        <div class="flex items-center justify-between text-sm">
                            <span class="opacity-80">{{ $row['label'] }}</span>
                            <span class="font-medium">{{ $row['count'] }}</span>
                        </div>
                    @empty
                        <p class="text-sm opacity-50">{{ __('filament-announcements::filament-announcements.statistics.empty') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
