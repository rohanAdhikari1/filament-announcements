<a
    href="{{ $url }}"
    wire:click="markAllRead"
    aria-label="{{ __('filament-announcements::filament-announcements.whats_new.toggle') }}"
    class="fi-filament-announcements-bell__trigger"
>
    <span aria-hidden="true">&#10024;</span>

    @if ($unreadCount > 0)
        <span class="fi-filament-announcements-bell__badge fi-filament-announcements-bell__badge--accent">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
    @endif
</a>
