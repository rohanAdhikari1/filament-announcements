<x-filament-panels::page>
    <x-filament::tabs>
        <x-filament::tabs.item
            :active="$activeTab === 'feed'"
            wire:click="setTab('feed')"
        >
            {{ __('filament-announcements::filament-announcements.announcement_center.feed_tab') }}
        </x-filament::tabs.item>

        <x-filament::tabs.item
            :active="$activeTab === 'timeline'"
            wire:click="setTab('timeline')"
        >
            {{ __('filament-announcements::filament-announcements.announcement_center.timeline_tab') }}
        </x-filament::tabs.item>
    </x-filament::tabs>

    <div class="mt-4">
        @if ($activeTab === 'feed')
            <livewire:filament-announcements::announcement-feed />
        @else
            <livewire:filament-announcements::announcement-timeline :key="'announcement-center-timeline'" />
        @endif
    </div>
</x-filament-panels::page>
