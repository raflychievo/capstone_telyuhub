@extends('layouts.users')

@section('users-content')
<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-8">

        <h1 class="text-2xl font-bold mb-6">Publish Event</h1>

        <p class="text-gray-700 mb-4">
            You may now finalize and publish your approved event.
        </p>

        {{-- EVENT SUMMARY --}}
        <div class="border p-4 rounded mb-6 bg-gray-50 space-y-2">
            <p><strong>Event Name:</strong> {{ $event->event_name }}</p>
            <p><strong>Type:</strong> {{ $event->event_type }}</p>
            <p>
                <strong>Location:</strong>
                {{ $event->location ? $event->location : 'Online' }}
            </p>

            {{-- DATE --}}
            <p>
                <strong>Date:</strong>
                {{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}
            </p>

            {{-- TIME --}}
            <p>
                <strong>Time:</strong>
                {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }}
            </p>
        </div>

        {{-- FORM --}}
        <form action="{{ route('users.events.publish', $event->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              x-data="{ requiresRegistration: {{ $event->requires_registration ? 'true' : 'false' }} }">

            @csrf

            {{-- POSTER --}}
            <div>
                <label class="block font-semibold mb-1">Upload Poster</label>
                <input type="file"
                       id="posterInput"
                       name="poster"
                       accept="image/*"
                       class="w-full border p-2 rounded">

                @error('poster')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

                <div class="mt-4">
                    <img id="posterPreview"
                         src="{{ $event->poster ? asset('storage/posters/' . $event->poster) : '' }}"
                         class="{{ $event->poster ? '' : 'hidden' }} w-64 h-auto rounded shadow">
                </div>
            </div>

            {{-- DESCRIPTION --}}
            <div>
                <label class="block font-semibold mb-1">Final Event Description</label>
                <textarea name="final_description"
                          class="w-full border p-2 rounded h-32"
                          required>{{ old('final_description', $event->description) }}</textarea>
            </div>

            {{-- CONTACT PERSON --}}
            <div>
                <label class="block font-semibold mb-1">Contact Person Name</label>
                <input type="text"
                       name="contact_person"
                       value="{{ old('contact_person', $event->contact_person) }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- CONTACT NUMBER --}}
            <div>
                <label class="block font-semibold mb-1">Contact Number</label>
                <input type="text"
                       name="contact_number"
                       value="{{ old('contact_number', $event->contact_number) }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- REGISTRATION --}}
            <div class="flex items-center space-x-2">
                <input type="checkbox"
                       name="requires_registration"
                       value="1"
                       x-model="requiresRegistration"
                       class="rounded border-gray-300">
                <label class="font-semibold">Requires Registration</label>
            </div>

            <div x-show="requiresRegistration" x-cloak>
                <label class="block font-semibold mb-1">Registration Link</label>
                <input type="url"
                       name="registration_link"
                       value="{{ old('registration_link', $event->registration_link) }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- SOCIAL MEDIA --}}
            <div>
                <label class="block font-semibold mb-1">Social Media Link</label>
                <input type="url"
                       name="social_media_link"
                       value="{{ old('social_media_link', $event->social_media_link) }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- ACTIONS --}}
            <div class="flex space-x-4">
                <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded">
                    Publish Event
                </button>

                <a href="{{ route('users.events.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

{{-- POSTER PREVIEW --}}
<script>
    document.getElementById('posterInput').addEventListener('change', function () {
        const preview = document.getElementById('posterPreview');
        const file = this.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        }
    });
</script>
@endsection
