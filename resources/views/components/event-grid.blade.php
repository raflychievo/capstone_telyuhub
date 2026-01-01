<section
    x-data="{ filter: 'all' }"
    class="max-w-6xl mx-auto px-4 py-10"
>
    {{-- HEADER --}}
    <div class="flex flex-col gap-4 mb-6">
        <h2 class="text-3xl font-bold">{{ $title }}</h2>

        @if ($filterable)
            <div class="flex flex-wrap gap-2">
                @foreach (['all' => 'All', '7' => '7 Days', '30' => '30 Days'] as $key => $label)
                    <button
                        @click="filter = '{{ $key }}'"
                        :class="filter === '{{ $key }}'
                            ? 'bg-red-600 text-white shadow'
                            : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
                        "
                        class="px-4 py-2 rounded-lg text-sm font-semibold
                               transition-all duration-200 hover:-translate-y-0.5"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- GRID --}}
    @if ($events->count())
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($events as $event)
                @php
                    $eventDate = $event->event_date?->startOfDay();
                    $daysUntil = $eventDate
                        ? now()->startOfDay()->diffInDays($eventDate, false)
                        : -1;
                @endphp


                <div
                    x-show="
                        !{{ $filterable ? 'true' : 'false' }} ||
                        filter === 'all' ||
                        (filter === '7' && {{ $daysUntil }} >= 0 && {{ $daysUntil }} <= 7) ||
                        (filter === '30' && {{ $daysUntil }} >= 0 && {{ $daysUntil }} <= 30)
                    "
                    x-transition
                    class="{{ $grayscale ? 'opacity-70 grayscale' : '' }}"
                >
                    @include('users.bookmarks._event-card', [
                        'event' => $event,
                        'eventDate' => $event->event_date->format('d M Y')
                    ])

                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">No events found.</p>
    @endif
</section>
