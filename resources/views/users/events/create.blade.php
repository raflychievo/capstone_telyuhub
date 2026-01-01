@extends('layouts.users')

@section('users-content')
<div class="px-10 py-5" x-data="{ isOnsite: {{ old('is_onsite', 1) }} == 1 }">
    <h1 class="text-2xl font-bold mb-6">Request New Event</h1>

    {{-- Error messages --}}
    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success message --}}
    @if (session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('users.events.store') }}" method="POST" class="grid grid-cols-2 gap-x-6">
        @csrf

        <div>
            <div class="mb-4">
                <label class="block font-semibold mb-1">Event Name</label>
                <input type="text" name="event_name" class="w-full border rounded px-3 py-2"
                       placeholder="e.g. Seminar Teknologi"
                       value="{{ old('event_name') }}" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Event Type</label>
                <input type="text" name="event_type" class="w-full border rounded px-3 py-2"
                       placeholder="e.g. Workshop / Webinar / Competition"
                       value="{{ old('event_type') }}" required>
            </div>

            {{-- Onsite Checkbox --}}
            <div class="mb-4">
                <label class="inline-flex items-center space-x-2">
                    <input type="checkbox" x-model="isOnsite" name="is_onsite" value="1" class="rounded border-gray-300">
                    <span class="font-semibold">Event is Onsite</span>
                </label>
            </div>

            {{-- Location input appears only if Onsite --}}
            <div class="mb-4" x-show="isOnsite" x-cloak>
                <label class="block font-semibold mb-1">Location</label>
                <input type="text" name="location" class="w-full border rounded px-3 py-2"
                       placeholder="Event location"
                       value="{{ old('location') }}">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Event Date</label>
                <input
                    type="date"
                    name="event_date"
                    class="w-full border rounded px-3 py-2"
                    value="{{ old('event_date') }}"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Event Time</label>
                <input
                    type="time"
                    name="event_time"
                    class="w-full border rounded px-3 py-2"
                    value="{{ old('event_time') }}"
                    required
                >
            </div>

        </div>

        <div>
            <div class="mb-4">
                <label class="block font-semibold mb-1">Organizer Name</label>
                <input type="text" name="organizer_name" class="w-full border rounded px-3 py-2"
                       placeholder="e.g. John Doe"
                       value="{{ old('organizer_name') }}">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Organizer Contact Number</label>
                <input type="text" name="organizer_contact_number" class="w-full border rounded px-3 py-2"
                       placeholder="e.g. 081234567890"
                       value="{{ old('organizer_contact_number') }}">
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Description (Optional)</label>
                <textarea name="description" class="w-full border rounded px-3 py-2"
                          rows="4" placeholder="Describe the event...">{{ old('description') }}</textarea>
            </div>
        </div>

        {{-- Hidden field for is_onsite when unchecked --}}
        <input type="hidden" name="is_onsite" :value="isOnsite ? 1 : 0">

        <div class="col-span-2 mt-4">
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                Submit Request
            </button>

            <a href="{{ route('users.events.index') }}"
               class="block text-center mt-3 text-blue-600 hover:underline">
               ← Back to My Requests
            </a>
        </div>
    </form>
</div>
@endsection
