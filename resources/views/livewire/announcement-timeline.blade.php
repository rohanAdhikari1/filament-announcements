<div class="fi-filament-announcements-timeline space-y-6">
    @forelse ($groups as $date => $announcements)
        <div>
            <p class="mb-3 text-xs font-semibold uppercase tracking-wide opacity-60">
                {{ \Illuminate\Support\Carbon::parse($date)->isToday() ? __('filament-announcements::filament-announcements.timeline.today') : \Illuminate\Support\Carbon::parse($date)->format('F j, Y') }}
            </p>

            <div class="relative space-y-4 border-l pl-4 dark:border-gray-700">
                @foreach ($announcements as $announcement)
                    @php($theme = $themes[$announcement->id])

                    <div wire:key="timeline-{{ $announcement->id }}" class="relative">
                        <span class="absolute -left-[21px] top-1.5 h-2.5 w-2.5 rounded-full border-2 border-white bg-gray-400 dark:border-gray-900 dark:bg-gray-600"></span>

                        <div class="rounded-lg border p-3 {{ $theme->containerClasses }}">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-sm font-semibold {{ $theme->textClasses }}">
                                    {{ $announcement->title }}
                                </p>
                                <span class="shrink-0 text-xs opacity-60">
                                    {{ ($announcement->publish_at ?? $announcement->created_at)->format('g:i A') }}
                                </span>
                            </div>

                            @if ($announcement->description)
                                <p class="mt-1 text-sm {{ $theme->textClasses }} opacity-80">
                                    {{ $announcement->description }}
                                </p>
                            @endif

                            <p class="mt-2 text-xs opacity-60">
                                {{ $announcement->type->getLabel() }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <p class="py-8 text-center text-sm opacity-60">
            {{ __('filament-announcements::filament-announcements.timeline.empty') }}
        </p>
    @endforelse
</div>
