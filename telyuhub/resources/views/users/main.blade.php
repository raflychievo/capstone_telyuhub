@extends('layouts.users')

@section('users-content')
<div>
    <img class="w-screen" src="{{ asset($banner ?? 'images/banner_main.png') }}" alt="Banner">

    <section class="max-w-6xl mx-auto px-4 py-10">
        <h2 class="text-3xl font-bold mb-6">{{ $sectionTitle ?? 'Upcoming Events' }}</h2>

        @if ($upcomingEvents->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($upcomingEvents as $event)
                    @php
                        $posterPath = $event->poster && \Illuminate\Support\Facades\Storage::disk('public')->exists('posters/' . $event->poster)
                            ? 'storage/posters/' . $event->poster
                            : 'images/default-poster.png';
                    @endphp

                    <div x-data="{ bookmarked: {{ $event->is_bookmarked_by_user ? 'true' : 'false' }} }"
                        class="rounded-2xl relative group overflow-hidden hover:bg-white hover:shadow-lg transition-all">

                        <button
                            @click.stop="
                                bookmarked = !bookmarked;
                                const btn = $el;
                                btn.classList.add('scale-125');
                                setTimeout(() => btn.classList.remove('scale-125'), 150);
                                fetch('{{ route('events.bookmark', $event->id) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                })
                                .then(response => response.json())
                                .then(data => bookmarked = data.is_bookmarked)
                                .catch(() => bookmarked = !bookmarked);
                            "
                            class="absolute top-3 right-3 z-10 p-2 rounded-full text-red-600
                                opacity-0 group-hover:opacity-100 transition-all duration-300 shadow hover:scale-110"
                        >
                            <svg x-show="!bookmarked" x-cloak xmlns="http://www.w3.org/2000/svg"
                                class="h-7 w-7 transition-transform duration-150" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 21.682 4.318 12.682a4.5 4.5 0 010-6.364z"/>
                            </svg>

                            <svg x-show="bookmarked" x-cloak xmlns="http://www.w3.org/2000/svg"
                                class="h-7 w-7 transition-transform duration-150" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                    clip-rule="evenodd"/>
                            </svg>
                        </button>

                        <a href="{{ route('users.events.show', $event->id) }}">
                            <img src="{{ asset($posterPath) }}" alt="{{ $event->event_name }} Poster"
                                class="rounded-2xl w-full h-60 object-cover"/>
                            <div class="py-4 px-3 space-y-2">
                                <div class="flex justify-between">
                                    <p class="rounded-xl bg-red-800 text-white text-sm w-min py-1 px-3">{{ $event->event_type }}</p>
                                    <p class="text-gray-500 text-sm mt-2">
                                        {{ \Carbon\Carbon::parse($event->event_time)->format('d M Y') }}
                                    </p>
                                </div>
                                <h3 class="text-xl font-semibold line-clamp-2">{{ $event->event_name }}</h3>
                                <p class="flex items-center font-semibold text-gray-600">
                                    <img class="h-5 mr-2" src="{{ asset($event->location_icon ?? 'images/location_ic.svg') }}" alt="">
                                    {{ $event->is_onsite ? $event->location : 'Online' }}
                                </p>
                            </div>
                        </a>
                    </div>

                @endforeach
            </div>
        @else
            <p class="text-gray-600">{{ $noEventsText ?? 'No upcoming events.' }}</p>
        @endif
    </section>
</div>
@endsection
