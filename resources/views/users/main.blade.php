@extends('layouts.users')

@section('users-content')
<div>
    <img class="w-screen" src="{{ asset($banner ?? 'images/banner_main.png') }}" alt="Banner">

    <div class="space-y-15">

        {{-- ================= UPCOMING EVENTS ================= --}}
        <section x-data="{ filter: 'all' }" class="max-w-6xl mx-auto py-10">
            <div class="flex mb-10 space-x-10">
                <h2 class="text-3xl font-bold">{{ $sectionTitle ?? 'Upcoming Events' }}</h2>

                <div class="flex flex-wrap gap-2">
                    @foreach (['all' => 'All', '7' => '7 Days', '30' => '30 Days'] as $key => $label)
                        <button
                            @click="filter = '{{ $key }}'"
                            :class="filter === '{{ $key }}' ? 'bg-red-600 text-white shadow' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                            class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200 hover:-translate-y-0.5"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            @if ($upcomingEvents->count())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($upcomingEvents as $event)
                        @php
                            $daysUntil = now()->startOfDay()->diffInDays($event->event_date, false);
                        @endphp

                        <x-event-card :event="$event" :days-until="$daysUntil" show-bookmark />
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">No upcoming events.</p>
            @endif
        </section>

        {{-- ================= PAST EVENTS ================= --}}
        <section class="max-w-6xl mx-auto px-4 pb-16">
            <h2 class="text-3xl font-bold mb-10">Past Events</h2>

            @if ($pastEvents->count())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($pastEvents as $event)
                        <x-event-card :event="$event" grayscale />
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">No past events.</p>
            @endif
        </section>

    </div>
</div>
@endsection
