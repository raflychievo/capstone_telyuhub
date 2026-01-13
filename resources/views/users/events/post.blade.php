@extends('layouts.users')

@section('users-content')
<div class="bg-gray-100 min-h-screen py-10">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg p-8">

        <h1 class="text-2xl font-bold mb-6">Publish Event</h1>

        {{-- EVENT SUMMARY --}}
        <div class="border p-4 rounded mb-6 bg-gray-50 space-y-2">
            <p><strong>Event Name:</strong> {{ $event->event_name }}</p>
            <p><strong>Type:</strong> {{ $event->event_type }}</p>
            <p><strong>Location:</strong> {{ $event->location ?? 'Online' }}</p>
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}</p>
            <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }}</p>
        </div>

        {{-- FORM --}}
        <form id="publishForm" action="{{ route('users.events.publish', $event->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              x-data="{ requiresRegistration: {{ $event->requires_registration ? 'true' : 'false' }} }">

            @csrf

            {{-- POSTER --}}
            <div>
                <label class="block font-semibold mb-1">Upload Poster</label>
                <input type="file" id="posterInput" accept="image/*" class="w-full border p-2 rounded" required>
                <p class="text-gray-500 text-sm mt-1">
                    Recommended size: 1080x1920 px (portrait). Crop as needed.
                </p>
                <div class="mt-4">
                    <img id="posterPreview" class="hidden w-full max-w-md rounded shadow">
                </div>
                <input type="hidden" name="poster_cropped" id="posterCropped">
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
                <input type="text" name="contact_person"
                       value="{{ old('contact_person', $event->contact_person) }}"
                       class="w-full border p-2 rounded" required>
            </div>

            {{-- CONTACT NUMBER --}}
            <div>
                <label class="block font-semibold mb-1">Contact Number</label>
                <input type="text" name="contact_number"
                       value="{{ old('contact_number', $event->contact_number) }}"
                       class="w-full border p-2 rounded" required>
            </div>

            {{-- REGISTRATION --}}
            <div class="flex items-center space-x-2">
                <input type="checkbox" name="requires_registration" value="1"
                       x-model="requiresRegistration"
                       class="rounded border-gray-300">
                <label class="font-semibold">Requires Registration</label>
            </div>

            <div x-show="requiresRegistration" x-cloak>
                <label class="block font-semibold mb-1">Registration Link</label>
                <input type="url" name="registration_link"
                       value="{{ old('registration_link', $event->registration_link) }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- SOCIAL MEDIA --}}
            <div>
                <label class="block font-semibold mb-1">Social Media Link</label>
                <input type="url" name="social_media_link"
                       value="{{ old('social_media_link', $event->social_media_link) }}"
                       class="w-full border p-2 rounded">
            </div>

            {{-- ACTIONS --}}
            <div class="flex space-x-4">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded">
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

{{-- CROPPER SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.5.13/dist/cropper.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.5.13/dist/cropper.min.css" rel="stylesheet"/>

<script>
let cropper;
const posterInput = document.getElementById('posterInput');
const posterPreview = document.getElementById('posterPreview');
const form = document.getElementById('publishForm');
const posterCropped = document.getElementById('posterCropped');

posterInput.addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;

    posterPreview.src = URL.createObjectURL(file);
    posterPreview.classList.remove('hidden');

    if (cropper) cropper.destroy();

    cropper = new Cropper(posterPreview, {
        aspectRatio: 16 / 9, // portrait
        viewMode: 1,
        movable: true,
        zoomable: true,
        rotatable: false,
        scalable: false,
        autoCropArea: 1,
    });
});

form.addEventListener('submit', function(e) {
    if (!cropper) return; // poster required

    e.preventDefault();

    cropper.getCroppedCanvas().toBlob((blob) => {
        const file = new File([blob], 'poster.png', { type: 'image/png' });
        const data = new FormData(form);
        data.set('poster', file); // replace original file with cropped

        fetch(form.action, {
            method: 'POST',
            body: data,
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).then(res => {
            if (res.ok) {
                window.location.href = "{{ route('users.events.index') }}";
            } else {
                alert("Failed to publish event. Please try again.");
            }
        }).catch(err => {
            console.error(err);
            alert("An error occurred while submitting the form.");
        });
    });
});
</script>
@endsection
