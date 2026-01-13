@extends('layouts.users')

@section('users-content')
<div class="space-y-20">

    {{-- ================= UPCOMING BOOKMARKS ================= --}}
    <section class="max-w-6xl mx-auto py-10">
        <div class="flex flex-wrap items-center justify-between mb-6 gap-4">
            <h2 class="text-2xl font-bold">Upcoming Bookmarked Events</h2>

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
                            {{ $filter === (string) $key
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
                    <div class="event-item rounded-2xl relative group overflow-hidden hover:bg-white hover:shadow-lg transition-all {{ $index >= 3 ? 'hidden' : '' }}">
                        @include('users.bookmarks._event-card', ['event' => $event])
                    </div>
                @endforeach
            </div>

            @if ($upcomingEvents->count() > 3)
                <div class="text-center mt-6">
                    <button type="button" class="see-more-btn text-sm text-gray-700 font-medium" data-section="upcoming-events">
                        See More
                    </button>
                </div>
            @endif
        @else
            <p class="text-gray-600">No upcoming bookmarked events.</p>
        @endif
    </section>

    {{-- ================= PAST BOOKMARKS ================= --}}
    <section class="max-w-6xl mx-auto pb-16">
        <h2 class="text-2xl font-bold mb-6">Past Bookmarked Events</h2>

        @if ($pastEvents->count())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 past-events">
                @foreach ($pastEvents as $index => $event)
                    <div class="event-item opacity-70 grayscale {{ $index >= 3 ? 'hidden' : '' }}">
                        @include('users.bookmarks._event-card', ['event' => $event])
                    </div>
                @endforeach
            </div>

            @if ($pastEvents->count() > 3)
                <div class="text-center mt-6">
                    <button type="button" class="see-more-btn text-sm text-gray-700 font-medium" data-section="past-events">
                        See More
                    </button>
                </div>
            @endif
        @else
            <p class="text-gray-600">No past bookmarked events.</p>
        @endif
    </section>

</div>
@endsection
