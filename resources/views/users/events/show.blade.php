@extends('layouts.users')

@section('users-content')
<div x-data="{ bookmarked: {{ $event->is_bookmarked_by_user ? 'true' : 'false' }} }"
    class="mt-20 mx-10">
    @php
        $posterPath = $event->poster && \Illuminate\Support\Facades\Storage::disk('public')->exists('posters/' . $event->poster)
            ? 'storage/posters/' . $event->poster
            : 'images/default-poster.png';
    @endphp

    <img src="{{ asset($posterPath) }}" alt="{{ $event->event_name }} Poster" class="rounded-3xl w-full h-96 object-cover">

    <div class="space-y-5 mt-10">
        <h1 class="text-3xl font-bold">{{ $event->event_name }}</h1>
        <div class="flex space-x-5">
            <p class="rounded-xl bg-red-800 text-white font-semibold items-center w-min py-1 px-4 mt-">{{ $event->event_type }}</p>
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
                    ? 'bg-red-600 text-white hover:bg-red-700'
                    : 'bg-gray-300 text-gray-700 hover:bg-gray-300'"
                class="px-5 py-2 rounded-xl
                    font-semibold text-sm shadow transition-all
                    hover:scale-105"
            >
                <span x-text="bookmarked ? 'Bookmarked' : 'Bookmark'"></span>
            </button>
        </div>

    </div>
    <hr class="rounded border-2 text-gray-300 my-10">
    <div class="grid grid-cols-3 mt-5">
        <div class="space-y-5">
            <h1 class="text-2xl font-semibold">Details</h1>
            <div class="space-y-3">
                <p><b>Start Date:</b> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</p>
                <p><b>Time Start:</b> {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }} WIB</p>
                <p><b>Location:</b> {{ $event->is_onsite ? $event->location : 'Online' }}</p>
            </div>
        </div>
        <div class="space-y-5">
            <h1 class="text-2xl font-semibold">More Information</h1>
            <div class="space-y-3">
                <p><b>Contact Person:</b>
                    {{ $event->contact_person
                        ? $event->contact_number . ' (' . $event->contact_person . ')'
                        : $event->contact_number
                    }}
                </p>

                <p><b>Social Media:</b> </p>
            </div>
        </div>
        @if($event->requires_registration && $event->registration_link)
            <div class="space-y-5">
                <h1 class="text-2xl font-semibold">Registration</h1>
                <div class="space-y-3">
                    <a href="{{ $event->registration_link }}"
                    target="_blank"
                    class="text-blue-600 hover:underline">
                    Register Here
                    </a>
                </div>
            </div>
        @endif
    </div>
    <hr class="rounded border-2 text-gray-300 my-10">
    <p class="mb-10 max-w-full break-words whitespace-pre-line text-gray-700 leading-relaxed">
        {{ $event->description }}
    </p>

</div>
@endsection
