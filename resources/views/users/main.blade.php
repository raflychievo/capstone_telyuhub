@extends('layouts.users')

@section('users-content')
<div class="bg-gray-100">

    <!-- VIDEO BANNER -->
    <div class="relative w-full h-[420px] overflow-hidden rounded-b-[3rem]">

        <video
            class="absolute inset-0 w-full h-full object-cover scale-105"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
        >
            <source src="{{ asset('videos/banner.mp4') }}" type="video/mp4">
        </video>

        <!-- overlay -->
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

        <!-- banner text -->
        <div class="relative z-10 h-full flex flex-col justify-center px-10 max-w-7xl mx-auto">
            <h1 class="text-white text-4xl md:text-5xl font-extrabold leading-tight">
                Discover Events.<br>
                <span class="text-[#FFE5E5]">Create Moments.</span>
            </h1>

            <p class="text-white/90 mt-4 max-w-xl">
                Workshops, seminars, competitions — all in one place ✨
            </p>

            <div class="mt-6 flex gap-4">
                <a
                    href="#events"
                    class="bg-[#B22D30] hover:bg-[#731e20] transition px-6 py-3 rounded-xl
                    text-white font-semibold shadow-lg"
                >
                    Explore Events
                </a>

                <a
                    href="{{ route('users.events.create') }}"
                    class="bg-white/20 hover:bg-white/30 backdrop-blur-md transition
                    px-6 py-3 rounded-xl text-white font-semibold"
                >
                    Host an Event
                </a>
            </div>
        </div>
    </div>

    <!-- EVENTS SECTION -->
    <section id="events" class="max-w-7xl mx-auto px-6 py-16">
        <h2 class="text-4xl font-bold text-gray-800 mb-12">
            {{ $sectionTitle ?? 'Upcoming Events' }} ✨
        </h2>

        @if ($upcomingEvents->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($upcomingEvents as $event)
                    @php
                        $posterPath = $event->poster &&
                        \Illuminate\Support\Facades\Storage::disk('public')->exists('posters/' . $event->poster)
                            ? 'storage/posters/' . $event->poster
                            : 'images/default-poster.png';
                    @endphp

                    <!-- EVENT CARD -->
                    <div
                        x-data="{ bookmarked: {{ $event->is_bookmarked_by_user ? 'true' : 'false' }} }"
                        class="group relative bg-white/80 backdrop-blur-md
                        rounded-3xl overflow-hidden
                        shadow-lg hover:shadow-2xl
                        transition-all duration-300
                        hover:-translate-y-2"
                    >

                        <!-- BOOKMARK -->
                        <button
                            @click.stop="
                                bookmarked = !bookmarked;
                                fetch('{{ route('events.bookmark', $event->id) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                })
                                .then(res => res.json())
                                .then(data => bookmarked = data.is_bookmarked)
                                .catch(() => bookmarked = !bookmarked);
                            "
                            class="absolute top-4 right-4 z-20
                            p-2.5 rounded-full bg-white/90 backdrop-blur
                            text-red-500 shadow
                            opacity-0 group-hover:opacity-100
                            transition-all hover:scale-110"
                        >
                            <svg x-show="!bookmarked" x-cloak xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 21.682 4.318 12.682a4.5 4.5 0 010-6.364z"/>
                            </svg>

                            <svg x-show="bookmarked" x-cloak xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                    clip-rule="evenodd"/>
                            </svg>
                        </button>

                        <!-- CARD -->
                        <a href="{{ route('users.events.show', $event->id) }}" class="block">
                            <div class="relative overflow-hidden">
                                <img
                                    src="{{ asset($posterPath) }}"
                                    alt="{{ $event->event_name }}"
                                    class="w-full h-64 object-cover
                                    transition-transform duration-500
                                    group-hover:scale-110"
                                >

                                <span class="absolute bottom-3 left-3
                                    px-4 py-1 rounded-full text-xs font-semibold
                                    bg-[#B22D30] text-white shadow">
                                    {{ $event->event_type }}
                                </span>
                            </div>

                            <div class="p-5 space-y-3">
                                <p class="text-sm text-gray-400">
                                    {{ \Carbon\Carbon::parse($event->event_time)->format('d M Y') }}
                                </p>

                                <h3 class="text-xl font-bold text-gray-800 line-clamp-2">
                                    {{ $event->event_name }}
                                </h3>

                                <p class="flex items-center gap-2 text-gray-600 font-medium">
                                    <img
                                        class="h-5"
                                        src="{{ asset($event->location_icon ?? 'images/location_ic.svg') }}"
                                        alt=""
                                    >
                                    {{ $event->is_onsite ? $event->location : 'Online Event 💻' }}
                                </p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-500 py-20">
                {{ $noEventsText ?? 'No upcoming events right now 😴' }}
            </div>
        @endif
    </section>
</div>
@endsection
