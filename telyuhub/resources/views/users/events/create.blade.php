<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request New Event</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen py-10">

    <div class="max-w-xl mx-auto bg-white p-8 shadow rounded-lg">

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

        <form action="{{ route('users.events.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Event Name --}}
            <div>
                <label class="block font-semibold mb-1">Event Name</label>
                <input type="text" name="event_name" class="w-full border rounded px-3 py-2"
                       placeholder="e.g. Seminar Teknologi"
                       value="{{ old('event_name') }}" required>
            </div>

            {{-- Event Type --}}
            <div>
                <label class="block font-semibold mb-1">Event Type</label>
                <input type="text" name="event_type" class="w-full border rounded px-3 py-2"
                       placeholder="e.g. Workshop / Webinar / Competition"
                       value="{{ old('event_type') }}" required>
            </div>

            {{-- Location --}}
            <div>
                <label class="block font-semibold mb-1">Location</label>
                <input type="text" name="location" class="w-full border rounded px-3 py-2"
                       placeholder="e.g. Campus Hall / Online"
                       value="{{ old('location') }}" required>
            </div>

            {{-- Event Time --}}
            <div>
                <label class="block font-semibold mb-1">Event Time</label>
                <input type="datetime-local" name="event_time" class="w-full border rounded px-3 py-2"
                       value="{{ old('event_time') }}" required>
            </div>

            {{-- Organizer Name --}}
            <div>
                <label class="block font-semibold mb-1">Organizer Name</label>
                <input type="text" name="organizer_name" class="w-full border rounded px-3 py-2"
                       placeholder="e.g. John Doe"
                       value="{{ old('organizer_name') }}">
            </div>

            {{-- Organizer Contact Number --}}
            <div>
                <label class="block font-semibold mb-1">Organizer Contact Number</label>
                <input type="text" name="organizer_contact_number" class="w-full border rounded px-3 py-2"
                       placeholder="e.g. 081234567890"
                       value="{{ old('organizer_contact_number') }}">
            </div>

            <div>
                <label class="block font-semibold mb-1">Is the event onsite?</label>
                <select name="is_onsite" class="w-full border rounded px-3 py-2" required>
                    <option value="1" {{ old('is_onsite') == 1 ? 'selected' : '' }}>Onsite</option>
                    <option value="0" {{ old('is_onsite') == 0 ? 'selected' : '' }}>Online</option>
                </select>
            </div>


            {{-- Description --}}
            <div>
                <label class="block font-semibold mb-1">Description (Optional)</label>
                <textarea name="description" class="w-full border rounded px-3 py-2"
                          rows="4" placeholder="Describe the event...">{{ old('description') }}</textarea>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                Submit Request
            </button>

            {{-- Back --}}
            <a href="{{ route('users.events.index') }}"
               class="block text-center mt-3 text-blue-600 hover:underline">
                ← Back to My Requests
            </a>
        </form>

    </div>

</body>
</html>
