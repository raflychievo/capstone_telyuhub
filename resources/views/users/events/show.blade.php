@extends('layouts.users')

@section('users-content')
<div class="mt-20 mx-10">
    @php
        $posterPath = $event->poster && \Illuminate\Support\Facades\Storage::disk('public')->exists('posters/' . $event->poster)
            ? 'storage/posters/' . $event->poster
            : 'images/default-poster.png';
    @endphp

    <img src="{{ asset($posterPath) }}" alt="{{ $event->event_name }} Poster" class="rounded-3xl w-full h-96 object-cover">
    <div class="space-y-5 mt-10">
        <h1 class="text-3xl font-bold">{{ $event->event_name }}</h1>
        <p class="rounded-xl bg-red-800 text-white font-semibold w-min py-1 px-4 mt-">{{ $event->event_type }}</p>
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
    <p class="mb-10">
        {{ $event->description }}
    </p>
</div>
@endsection
