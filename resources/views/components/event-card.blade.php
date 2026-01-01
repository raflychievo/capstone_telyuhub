@props([
    'event',
    'showBookmark' => false,
    'grayscale' => false,
    'daysUntil' => null,
])

@php
    $posterPath = $event->poster &&
        \Illuminate\Support\Facades\Storage::disk('public')->exists('posters/' . $event->poster)
        ? 'storage/posters/' . $event->poster
        : 'images/default-poster.png';
@endphp

<div
    x-data="{ bookmarked: {{ $event->is_bookmarked_by_user ? 'true' : 'false' }} }"
    @if(!is_null($daysUntil))
        x-show="
            {{ $daysUntil }} >= 0 &&
            (
                filter === 'all' ||
                (filter === '7' && {{ $daysUntil }} <= 7) ||
                (filter === '30' && {{ $daysUntil }} <= 30)
            )
        "
    @endif
    x-transition
    class="rounded-2xl relative group overflow-hidden
           hover:bg-white hover:shadow-lg transition-all
           {{ $grayscale ? 'opacity-70 grayscale' : '' }}"
>
    @if($showBookmark)
        <button
            @click.stop="
                fetch('{{ route('events.bookmark', $event->id) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => bookmarked = data.is_bookmarked)
            "
            :class="bookmarked
                ? 'text-red-600 hover:text-red-700'
                : 'text-gray-400 hover:text-gray-500'"
            class="absolute top-2 right-2 z-10 p-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-all shadow hover:scale-110"
            :title="bookmarked ? 'Remove bookmark' : 'Add bookmark'"
        >
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-5 w-5"
                 viewBox="0 0 20 20"
                 fill="currentColor">
                <path fill-rule="evenodd"
                      d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                      clip-rule="evenodd"/>
            </svg>
        </button>
    @endif

    <a href="{{ route('users.events.show', $event->id) }}">
        <img
            src="{{ asset($posterPath) }}"
            alt="{{ $event->event_name }} Poster"
            class="rounded-2xl w-full h-44 object-cover"
        />

        <div class="py-3 px-3 space-y-1.5">
            <div class="flex justify-between items-center">
                <span class="bg-red-800 text-white text-xs px-2 py-0.5 rounded-lg">
                    {{ $event->event_type }}
                </span>
                <span class="text-gray-500 text-xs">
                    {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                </span>
            </div>

            <h3 class="text-base font-semibold line-clamp-2">
                {{ $event->event_name }}
            </h3>

            <p class="flex items-center text-sm font-medium text-gray-600">
                <img class="h-4 mr-1.5" src="{{ asset('images/location_ic.svg') }}" alt="">
                {{ $event->is_onsite && $event->location ? $event->location : 'Online' }}
            </p>
        </div>
    </a>
</div>
