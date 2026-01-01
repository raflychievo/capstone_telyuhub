@extends('layouts.users')

@section('users-content')
<div class="space-y-20">
    @php
        $upcomingEvents = $bookmarkedEvents->filter(fn ($event) =>
            \Carbon\Carbon::parse($event->event_date)->isToday() ||
            \Carbon\Carbon::parse($event->event_date)->isFuture()
        );

        $pastEvents = $bookmarkedEvents->filter(fn ($event) =>
            \Carbon\Carbon::parse($event->event_date)->isPast() &&
            !\Carbon\Carbon::parse($event->event_date)->isToday()
        );
    @endphp

    {{-- ================= UPCOMING BOOKMARKS ================= --}}
    <section
        x-data="{ filter: 'all' }"
        class="max-w-6xl mx-auto py-10"
    >
        <div class="flex flex-wrap items-center justify-between mb-6 gap-4">
            <h2 class="text-3xl font-bold">Upcoming Bookmarked Events</h2>

            <div class="flex gap-2">
                <button
                    @click="filter = 'all'"
                    :class="filter === 'all'
                        ? 'bg-red-600 text-white'
                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                    "
                    class="px-3 py-1.5 rounded-lg text-sm font-semibold transition-all duration-200"
                >
                    All
                </button>

                <button
                    @click="filter = '7'"
                    :class="filter === '7'
                        ? 'bg-red-600 text-white'
                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                    "
                    class="px-3 py-1.5 rounded-lg text-sm font-semibold transition-all duration-200"
                >
                    7 Days
                </button>

                <button
                    @click="filter = '30'"
                    :class="filter === '30'
                        ? 'bg-red-600 text-white'
                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                    "
                    class="px-3 py-1.5 rounded-lg text-sm font-semibold transition-all duration-200"
                >
                    30 Days
                </button>
            </div>
        </div>

        @if ($upcomingEvents->count())
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($upcomingEvents as $event)
                    @php
                        $daysUntil = now()->diffInDays(
                            \Carbon\Carbon::parse($event->event_date),
                            false
                        );
                    @endphp

                    <div
                        x-show="
                            filter === 'all' ||
                            (filter === '7' && {{ $daysUntil }} <= 7) ||
                            (filter === '30' && {{ $daysUntil }} <= 30)
                        "
                        x-transition
                    >
                        @include('users.bookmarks._event-card', ['event' => $event])
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-600">No upcoming bookmarked events.</p>
        @endif
    </section>

    {{-- ================= PAST BOOKMARKS ================= --}}
    <section class="max-w-6xl mx-auto pb-16">
        <h2 class="text-3xl font-bold mb-6">Past Bookmarked Events</h2>

        @if ($pastEvents->count())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($pastEvents as $event)
                    <div class="opacity-70 grayscale">
                        @include('users.bookmarks._event-card', ['event' => $event])
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-600">No past bookmarked events.</p>
        @endif
    </section>
</div>
@endsection
