@extends('layouts.users')

@section('users-content')
<div>
    <div class="space-y-10 max-w-6xl mx-auto py-10">

        {{-- ================= HEADING ================= --}}
        <h2 class="text-3xl font-bold mb-6">
            @if(request('q'))
                Search results for "{{ request('q') }}"
            @else
                All Events
            @endif
        </h2>

        {{-- ================= FILTER BUTTONS ================= --}}
        <div class="flex flex-wrap gap-2 mb-6">
            @php $currentFilter = request('filter') ?? 'all'; @endphp

            @foreach ([
                'past' => 'Past',
                '7'    => 'Next 7 Days',
                '30'   => 'Next 30 Days',
                'all'  => 'All'
            ] as $key => $label)
                <a
                    href="{{ route('users.events.catalog', array_merge(request()->except('page'), ['filter' => $key])) }}"
                    class="px-4 py-2 rounded-lg text-sm font-semibold transition-all
                        {{ $currentFilter === $key
                            ? 'bg-red-600 text-white shadow'
                            : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- ================= EVENTS GRID ================= --}}
        @if ($events->count())
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 my-15">
                @foreach ($events as $event)
                    @php
                        $posterPath = $event->poster &&
                            \Illuminate\Support\Facades\Storage::disk('public')->exists('posters/' . $event->poster)
                            ? 'storage/posters/' . $event->poster
                            : 'images/default-poster.png';
                    @endphp

                    <div class="rounded-2xl overflow-hidden bg-white shadow hover:shadow-lg transition">
                        <a href="{{ route('users.events.show', $event->id) }}">
                            <img
                                src="{{ asset($posterPath) }}"
                                alt="{{ $event->event_name }}"
                                class="w-full h-40 object-cover"
                            />

                            <div class="p-4 space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="bg-red-800 text-white text-xs px-2 py-0.5 rounded-lg">
                                        {{ $event->event_type }}
                                    </span>
                                    <span class="text-gray-500 text-xs">
                                        {{ $event->event_date->format('d M Y') }}
                                    </span>
                                </div>

                                <h3 class="font-semibold line-clamp-2">
                                    {{ $event->event_name }}
                                </h3>

                                <p class="text-sm text-gray-600 flex items-center">
                                    <img src="{{ asset('images/location_ic.svg') }}" class="h-4 mr-1">
                                    {{ $event->is_onsite && $event->location ? $event->location : 'Online' }}
                                </p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- ================= PAGINATION ================= --}}
            <div class="mt-10 flex justify-center">
                {{ $events->links() }}
            </div>
        @else
            <div class="flex items-center justify-center h-60">
                <p class="text-gray-500 text-center">
                    No events found.
                </p>
            </div>
        @endif

    </div>
</div>
@endsection
