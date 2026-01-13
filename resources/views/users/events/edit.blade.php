@extends('layouts.users')

@section('users-content')
<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-8">
        <h1 class="text-2xl font-bold mb-6">Request Event Edit</h1>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Event Summary --}}
        <div class="border p-4 rounded mb-6 bg-gray-50 space-y-2">
            <p><strong>Event Name:</strong> {{ $requestEvent->event_name }}</p>
            <p><strong>Type:</strong> {{ $requestEvent->event_type }}</p>
            <p><strong>Location:</strong> {{ $requestEvent->location ?? 'Online' }}</p>
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($requestEvent->event_date)->format('d F Y') }}</p>
            <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($requestEvent->event_time)->format('H:i') }}</p>
        </div>

        {{-- Edit Form --}}
        <form action="{{ route('users.events.update.request', $requestEvent->id) }}"
              method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Event Name --}}
            <div>
                <label class="block font-semibold mb-1">Event Name</label>
                <input type="text" name="event_name"
                       value="{{ old('event_name', $requestEvent->event_name) }}"
                       class="w-full border p-2 rounded @error('event_name') border-red-500 @enderror" required>
            </div>

            {{-- Event Type --}}
            <div>
                <label class="block font-semibold mb-1">Event Type</label>
                <input type="text" name="event_type"
                       value="{{ old('event_type', $requestEvent->event_type) }}"
                       class="w-full border p-2 rounded @error('event_type') border-red-500 @enderror" required>
            </div>

            {{-- Event Category --}}
            <div>
                <label class="block font-semibold mb-1">Event Category</label>
                <select name="event_category" class="w-full border p-2 rounded @error('event_category') border-red-500 @enderror" required>
                    <option value="campus" {{ $requestEvent->event_category === 'campus' ? 'selected' : '' }}>Campus</option>
                    <option value="student_organization" {{ $requestEvent->event_category === 'student_organization' ? 'selected' : '' }}>Student Organization</option>
                    <option value="ukm" {{ $requestEvent->event_category === 'ukm' ? 'selected' : '' }}>UKM</option>
                </select>
            </div>

            {{-- Is Onsite --}}
            <div>
                <label class="inline-flex items-center space-x-2">
                    <input type="checkbox" name="is_onsite" id="is_onsite" value="1" {{ $requestEvent->is_onsite ? 'checked' : '' }}>
                    <span class="font-semibold">Is Onsite Event?</span>
                </label>
            </div>

            {{-- Location --}}
            <div id="location_field" class="{{ $requestEvent->is_onsite ? '' : 'hidden' }}">
                <label class="block font-semibold mb-1">Location</label>
                <input type="text" name="location"
                       value="{{ old('location', $requestEvent->location) }}"
                       class="w-full border p-2 rounded @error('location') border-red-500 @enderror">
            </div>

            {{-- Organizer Name --}}
            <div>
                <label class="block font-semibold mb-1">Organizer Name</label>
                <input type="text" name="organizer_name"
                       value="{{ old('organizer_name', $requestEvent->organizer_name) }}"
                       class="w-full border p-2 rounded @error('organizer_name') border-red-500 @enderror" required>
            </div>

            {{-- Organizer Contact --}}
            <div>
                <label class="block font-semibold mb-1">Organizer Contact</label>
                <input type="text" name="organizer_contact_number"
                       value="{{ old('organizer_contact_number', $requestEvent->organizer_contact_number) }}"
                       class="w-full border p-2 rounded @error('organizer_contact_number') border-red-500 @enderror">
            </div>

            {{-- Event Date --}}
            <div>
                <label class="block font-semibold mb-1">Event Date</label>
                <input type="date" name="event_date"
                    value="{{ old('event_date', $requestEvent->event_date ? $requestEvent->event_date->format('Y-m-d') : '') }}"
                    class="w-full border p-2 rounded @error('event_date') border-red-500 @enderror" required>
            </div>

            {{-- Event Time --}}
            <div>
                <label class="block font-semibold mb-1">Event Time</label>
                <input type="time" name="event_time"
                    value="{{ old('event_time', $requestEvent->event_time ? \Carbon\Carbon::parse($requestEvent->event_time)->format('H:i') : '') }}"
                    class="w-full border p-2 rounded @error('event_time') border-red-500 @enderror" required>
            </div>

            {{-- Description --}}
            <div>
                <label class="block font-semibold mb-1">Event Description</label>
                <textarea name="description" class="w-full border p-2 rounded h-32 @error('description') border-red-500 @enderror" required>{{ old('description', $requestEvent->description) }}</textarea>
            </div>

            {{-- Supporting Docs --}}
            <div>
                <label class="block font-semibold mb-1">Supporting Documents (Optional, max 2)</label>
                <input type="file" name="supporting_docs[]" multiple class="w-full border p-2 rounded @error('supporting_docs') border-red-500 @enderror">
            </div>

            {{-- Poster --}}
            <div>
                <label class="block font-semibold mb-1">Poster (Optional)</label>
                <input type="file" name="poster" accept="image/*" class="w-full border p-2 rounded @error('poster') border-red-500 @enderror">
                @if($requestEvent->poster)
                    <img src="{{ asset('storage/posters/' . $requestEvent->poster) }}" class="mt-2 w-64 rounded shadow">
                @endif
            </div>

            {{-- Actions --}}
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">Submit Edit Request</button>
                <a href="{{ route('users.events.requestEdit') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded">Cancel</a>
            </div>
        </form>
    </div>
</div>

{{-- JS to toggle location field --}}
<script>
document.getElementById('is_onsite').addEventListener('change', function() {
    const locationDiv = document.getElementById('location_field');
    if (this.checked) {
        locationDiv.classList.remove('hidden');
    } else {
        locationDiv.classList.add('hidden');
    }
});
</script>
@endsection
