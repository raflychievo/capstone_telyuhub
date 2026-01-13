@extends('layouts.users')

@section('users-content')
<div class="my-10">

    {{-- ================= BANNER ================= --}}
    <div class="px-10">
        <video
            class="w-full h-[350px] md:h-[450px] rounded-3xl object-cover"
            autoplay muted loop playsinline
        >
            <source src="{{ asset('videos/Banner.mp4') }}" type="video/mp4">
        </video>
    </div>

    {{-- ================= WELCOME ================= --}}
    <div class="flex justify-center items-center mt-20 px-4">
        <div
            class="rounded-[32px] bg-gradient-to-br from-pink-50 via-purple-50 to-blue-50
                shadow-xl w-full max-w-5xl px-12 pt-8 pb-12 border border-white">


            <div class="flex justify-center items-center space-x-8 mb-6">
                <img
                    src="{{ asset('images/logo.png') }}"
                    class="h-7"
                    alt="Logo">

                <span class="text-gray-300 text-3xl font-light">×</span>

                <img
                    src="{{ asset('images/telyu.png') }}"
                    alt="Telyu Logo"
                    class="h-11">
            </div>


            <div class="flex justify-center mb-6">
                <span
                    class="bg-indigo-100 text-indigo-600 text-sm font-semibold px-4 py-1 rounded-full">
                    🚀 Campus life, but cooler
                </span>
            </div>


            <div class="text-center">
                <h2 class="text-gray-800 font-black text-3xl mb-4 leading-snug">
                    Welcome to <span class="text-indigo-500">TelyuHub</span> 👋
                </h2>

                <p class="text-gray-600 font-medium text-lg leading-relaxed max-w-3xl mx-auto">
                    The place where <span class="text-pink-500 font-semibold">events</span>,
                    <span class="text-purple-500 font-semibold">communities</span>, and
                    <span class="text-blue-500 font-semibold">campus vibes</span> come together 🎓✨
                    Discover what’s happening, join the fun, and never miss a moment around
                    <span class="font-semibold text-gray-700">Telkom University</span>.
                </p>

                <!-- Feature chips -->
                <div class="flex flex-wrap justify-center gap-3 mt-8">
                    <span class="bg-white text-gray-700 px-4 py-2 rounded-full text-sm font-semibold shadow">
                        🎉 Events
                    </span>
                    <span class="bg-white text-gray-700 px-4 py-2 rounded-full text-sm font-semibold shadow">
                        👥 Communities
                    </span>
                    <span class="bg-white text-gray-700 px-4 py-2 rounded-full text-sm font-semibold shadow">
                        📢 Announcements
                    </span>
                    <span class="bg-white text-gray-700 px-4 py-2 rounded-full text-sm font-semibold shadow">
                        💡 Opportunities
                    </span>
                </div>


                <p class="mt-6 text-gray-500 text-sm">
                    Stay curious ✨ Stay connected 🤝 Stay involved 💖
                </p>
            </div>
        </div>
    </div>

    <hr class="rounded text-gray-300 border my-40 mx-10">

    {{-- ================= UPCOMING EVENTS ================= --}}
    <section id="upcoming-events" class="flex-1 mx-20 space-y-14">
        @php
            $activeFilter = (string) request()->query('filter', 'all');
        @endphp

        {{-- ------------------- Upcoming Events ------------------- --}}
        <div class="rounded-2xl bg-white shadow-md px-10 py-5">
            <div class="flex mb-10 space-x-10 justify-between items-center">
                <h2 class="text-2xl font-bold">Upcoming Events</h2>

                {{-- FILTER --}}
                <form
                    method="GET"
                    action="{{ url()->current() }}#upcoming-events"
                    class="flex flex-wrap gap-2"
                >
                    @foreach (['all' => 'All', '7' => '7 Days', '30' => '30 Days'] as $key => $label)
                        <button
                            type="submit"
                            name="filter"
                            value="{{ $key }}"
                            class="px-4 py-2 text-sm font-semibold transition
                                {{ $activeFilter === (string) $key
                                    ? 'text-red-600 font-bold'
                                    : 'text-gray-600 hover:underline' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </form>
            </div>

            @if ($upcomingEvents->count())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 upcoming-events">
                    @foreach ($upcomingEvents as $index => $event)
                        @php
                            $posterPath = $event->poster &&
                                Storage::disk('public')->exists('posters/' . $event->poster)
                                ? 'storage/posters/' . $event->poster
                                : 'images/default-poster.png';
                        @endphp

                        <div class="event-item rounded-2xl relative group overflow-hidden hover:bg-white hover:shadow-lg transition-all {{ $index >= 3 ? 'hidden' : '' }}">
                            <a href="{{ route('users.events.show', $event->id) }}">
                                <img src="{{ asset($posterPath) }}" alt="{{ $event->event_name }}" class="rounded-2xl w-full h-44 object-cover">
                                <div class="py-3 px-3 space-y-1.5">
                                    <div class="flex justify-between items-center">
                                        <span class="bg-red-800 text-white text-xs px-2 py-0.5 rounded-lg">{{ $event->event_type }}</span>
                                        <span class="text-gray-500 text-xs">{{ $event->event_date->format('d M Y') }}</span>
                                    </div>

                                    <h3 class="text-base font-semibold line-clamp-2">{{ $event->event_name }}</h3>
                                    <p class="flex items-center text-sm font-medium text-gray-600">
                                        <img class="h-4 mr-1.5" src="{{ asset('images/location_ic.svg') }}" alt="">
                                        {{ $event->is_onsite && $event->location ? $event->location : 'Online' }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                @if ($upcomingEvents->count() > 3)
                    <div class="text-center mt-6">
                        <button type="button" class="see-more-btn hover:underline font-semibold" data-section="upcoming-events">
                            See More
                        </button>
                    </div>
                @endif
            @else
                <p class="text-gray-600">No upcoming events.</p>
            @endif
        </div>

        {{-- ------------------- Student Association Events ------------------- --}}
        <div class="rounded-2xl bg-white shadow-md px-10 py-5">
            <div class="flex mb-10 space-x-10 justify-between items-center">
                <h2 class="text-2xl font-bold mb-5">Student Association Events</h2>

                {{-- FILTER --}}
                <form method="GET" action="{{ url()->current() }}#upcoming-events" class="flex flex-wrap gap-2 mb-5">
                    @foreach (['all' => 'All', '7' => '7 Days', '30' => '30 Days'] as $key => $label)
                        <button
                            type="submit"
                            name="filter"
                            value="{{ $key }}"
                            class="px-4 py-1 text-sm font-semibold transition
                                {{ $activeFilter === (string) $key
                                    ? 'text-red-600 font-bold'
                                    : 'text-gray-600 hover:underline' }}"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </form>
            </div>

            @if ($studentOrgEvents->count())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 student-org-events">
                    @foreach ($studentOrgEvents as $index => $event)
                        @php
                            $posterPath = $event->poster &&
                                Storage::disk('public')->exists('posters/' . $event->poster)
                                ? 'storage/posters/' . $event->poster
                                : 'images/default-poster.png';
                        @endphp

                        <div class="event-item rounded-2xl relative group overflow-hidden hover:bg-white hover:shadow-lg transition-all {{ $index >= 3 ? 'hidden' : '' }}">
                            <a href="{{ route('users.events.show', $event->id) }}">
                                <img src="{{ asset($posterPath) }}" alt="{{ $event->event_name }}" class="rounded-2xl w-full h-44 object-cover">
                                <div class="py-3 px-3 space-y-1.5">
                                    <div class="flex justify-between items-center">
                                        <span class="bg-red-800 text-white text-xs px-2 py-0.5 rounded-lg">{{ $event->event_type }}</span>
                                        <span class="text-gray-500 text-xs">{{ $event->event_date->format('d M Y') }}</span>
                                    </div>

                                    <h3 class="text-base font-semibold line-clamp-2">{{ $event->event_name }}</h3>
                                    <p class="flex items-center text-sm font-medium text-gray-600">
                                        <img class="h-4 mr-1.5" src="{{ asset('images/location_ic.svg') }}" alt="">
                                        {{ $event->is_onsite && $event->location ? $event->location : 'Online' }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                @if ($studentOrgEvents->count() > 3)
                    <div class="text-center mt-6">
                        <button type="button" class="see-more-btn hover:underline font-semibold" data-section="student-org-events">
                            See More
                        </button>
                    </div>
                @endif
            @else
                <p class="text-gray-600">No upcoming Student Association events.</p>
            @endif
        </div>

        {{-- ------------------- Past Events ------------------- --}}
        <div class="rounded-2xl bg-white shadow-md px-10 py-5">
            <h2 class="text-2xl font-bold mb-5">Past Events</h2>

            @if ($pastEvents->count())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 past-events">
                    @foreach ($pastEvents as $index => $event)
                        @php
                            $posterPath = $event->poster &&
                                Storage::disk('public')->exists('posters/' . $event->poster)
                                ? 'storage/posters/' . $event->poster
                                : 'images/default-poster.png';
                        @endphp

                        <div class="event-item rounded-2xl overflow-hidden opacity-70 grayscale {{ $index >= 3 ? 'hidden' : '' }}">
                            <a href="{{ route('users.events.show', $event->id) }}">
                                <img src="{{ asset($posterPath) }}" alt="{{ $event->event_name }}" class="rounded-2xl w-full h-44 object-cover">
                                <div class="py-3 px-3 space-y-1.5">
                                    <div class="flex justify-between items-center">
                                        <span class="bg-gray-500 text-white text-xs px-2 py-0.5 rounded-lg">{{ $event->event_type }}</span>
                                        <span class="text-gray-500 text-xs">{{ $event->event_date->format('d M Y') }}</span>
                                    </div>

                                    <h3 class="text-base font-semibold line-clamp-2">{{ $event->event_name }}</h3>
                                    <p class="flex items-center text-sm font-medium text-gray-600">
                                        <img class="h-4 mr-1.5" src="{{ asset('images/location_ic.svg') }}" alt="">
                                        {{ $event->is_onsite && $event->location ? $event->location : 'Online' }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                @if ($pastEvents->count() > 3)
                    <div class="text-center mt-6">
                        <button type="button" class="see-more-btn hover:underline font-semibold" data-section="past-events">
                            See More
                        </button>
                    </div>
                @endif
            @else
                <p class="text-gray-600">No past events.</p>
            @endif
        </div>
    </section>
</div>
@endsection
