@extends('layouts.users')

@section('users-content')
<div>
    <img class="w-screen" src="{{ asset('images/banner_main.png') }}" alt="Banner">

    {{-- UPCOMING EVENTS --}}
    <section class="max-w-6xl mx-auto px-4 py-10">
        <h2 class="text-3xl font-bold mb-6">Upcoming Events</h2>

        @if ($upcomingEvents->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @foreach ($upcomingEvents as $event)
                    <div class="bg-white shadow-md rounded-lg overflow-hidden
                                transform transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                        {{-- EVENT POSTER --}}
                      <img src="{{ $event->poster
        ? asset('storage/posters/' . $event->poster)
        : asset('images/no-poster.png') }}"
     alt="Poster" />

                        <div class="p-4">
                            <h3 class="text-xl font-semibold">{{ $event->event_name }}</h3>
                            <p class="text-gray-600">{{ $event->location }}</p>

                            <p class="text-gray-500 text-sm mt-2">
                                {{ \Carbon\Carbon::parse($event->event_time)->format('d M Y - H:i') }}
                            </p>

                            <a href=""
                               class="block mt-4 text-blue-600 hover:text-blue-800 font-semibold">
                                View Details →
                            </a>
                        </div>
                    </div>
                @endforeach

            </div>

        @else
            <p class="text-gray-600">No upcoming events.</p>
        @endif
    </section>

</div>
@endsection
