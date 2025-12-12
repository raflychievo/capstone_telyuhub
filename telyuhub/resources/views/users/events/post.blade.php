@extends('layouts.users')

@section('users-content')
<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-8">

        <h1 class="text-2xl font-bold mb-6">Publish Event</h1>

        <p class="text-gray-700 mb-4">
            You may now finalize and publish your approved event.
        </p>

        <div class="border p-4 rounded mb-6 bg-gray-50">
            <p><strong>Event Name:</strong> {{ $event->event_name }}</p>
            <p><strong>Type:</strong> {{ $event->event_type }}</p>
            <p><strong>Location:</strong> {{ $event->location }}</p>
            <p><strong>Time:</strong> {{ $event->event_time }}</p>
        </div>

        <form action="{{ route('users.events.publish', $event->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6">

            @csrf

            {{-- Upload Poster --}}
            <div>
                <label class="block font-semibold mb-1">Upload Poster</label>
                <input type="file"
                       id="posterInput"
                       name="poster"
                       accept="image/*"
                       class="w-full border p-2 rounded">

                {{-- Poster Preview --}}
                <div class="mt-4">
                    <img id="posterPreview"
                         src=""
                         class="hidden w-64 h-auto rounded shadow">
                </div>
            </div>

            {{-- Description --}}
            <div>
                <label class="block font-semibold mb-1">Final Event Description</label>
                <textarea name="final_description"
                          class="w-full border p-2 rounded h-32"
                          required>{{ $event->description }}</textarea>
            </div>

            <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded">
                Publish Event
            </button>

            <a href="{{ route('users.events.index') }}"
                class="bg-gray-500 text-white px-6 py-2 rounded">
                Cancel
            </a>

        </form>
    </div>
</div>

<script>
    const posterInput = document.getElementById('posterInput');
    const posterPreview = document.getElementById('posterPreview');

    posterInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            posterPreview.src = URL.createObjectURL(file);
            posterPreview.classList.remove('hidden');
        }
    });
</script>
@endsection
