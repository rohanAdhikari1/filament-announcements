<div class="fi-filament-announcements-timeline">
    @forelse ($groups as $date => $announcements)
        <div>
            <p class="fi-filament-announcements-timeline__date">
                {{ \Illuminate\Support\Carbon::parse($date)->isToday() ? __('filament-announcements::filament-announcements.timeline.today') : \Illuminate\Support\Carbon::parse($date)->format('F j, Y') }}
            </p>

            <div class="fi-filament-announcements-timeline__rail">
                @foreach ($announcements as $announcement)
                    @php($theme = $themes[$announcement->id])

                    <div wire:key="timeline-{{ $announcement->id }}" class="fi-filament-announcements-timeline__entry">
                        <span class="fi-filament-announcements-timeline__dot"></span>

                        <div class="fi-filament-announcements-timeline__card {{ $theme->containerClasses }}">
                            <div class="fi-filament-announcements-timeline__row">
                                <p class="fi-filament-announcements-timeline__title {{ $theme->textClasses }}">
                                    {{ $announcement->title }}
                                </p>
                                <span class="fi-filament-announcements-timeline__time">
                                    {{ ($announcement->publish_at ?? $announcement->created_at)->format('g:i A') }}
                                </span>
                            </div>

                            @if ($announcement->description)
                                <p class="fi-filament-announcements-timeline__description {{ $theme->textClasses }}">
                                    {{ $announcement->description }}
                                </p>
                            @endif

                            <p class="fi-filament-announcements-timeline__meta">
                                {{ $announcement->type->getLabel() }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <p class="fi-filament-announcements-timeline__empty">
            {{ __('filament-announcements::filament-announcements.timeline.empty') }}
        </p>
    @endforelse
</div>
