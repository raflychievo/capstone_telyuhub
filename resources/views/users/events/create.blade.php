@extends('layouts.users')

@section('users-content')
<div
    class="min-h-screen bg-gray-100 py-12 px-6"
    x-data="{ isOnsite: {{ old('is_onsite', 1) }} == 1 }"
>

    <div class="max-w-5xl mx-auto bg-white rounded-3xl shadow-lg p-10">

        <!-- TITLE -->
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            Request New Event ✨
        </h1>

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-100 text-red-700 px-5 py-4 rounded-2xl">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="mb-6 bg-green-100 text-green-700 px-5 py-4 rounded-2xl">
                {{ session('success') }}
            </div>
        @endif

        <!-- FORM -->
        <form
            action="{{ route('users.events.store') }}"
            method="POST"
            class="grid grid-cols-1 md:grid-cols-2 gap-8"
        >
            @csrf

            <!-- LEFT COLUMN -->
            <div class="space-y-6">

                <!-- EVENT NAME -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Event Name
                    </label>
                    <input
                        type="text"
                        name="event_name"
                        value="{{ old('event_name') }}"
                        placeholder="e.g. Seminar Teknologi"
                        required
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5
                        focus:ring-2 focus:ring-pink-200 focus:border-pink-300
                        transition"
                    >
                </div>

                <!-- EVENT TYPE -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Event Type
                    </label>
                    <input
                        type="text"
                        name="event_type"
                        value="{{ old('event_type') }}"
                        placeholder="Workshop / Webinar / Competition"
                        required
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5
                        focus:ring-2 focus:ring-pink-200 focus:border-pink-300
                        transition"
                    >
                </div>

                <!-- ONSITE TOGGLE -->
                <div class="flex items-center gap-3">
                    <input
                        type="checkbox"
                        x-model="isOnsite"
                        value="1"
                        class="w-5 h-5 rounded border-gray-300 text-pink-500 focus:ring-pink-300"
                    >
                    <span class="font-semibold text-gray-700">
                        This is an onsite event 🏢
                    </span>
                </div>

                <!-- LOCATION -->
                <div x-show="isOnsite" x-cloak>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Location
                    </label>
                    <input
                        type="text"
                        name="location"
                        value="{{ old('location') }}"
                        placeholder="Event location"
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5
                        focus:ring-2 focus:ring-pink-200 focus:border-pink-300
                        transition"
                    >
                </div>

                <!-- EVENT TIME -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Event Time
                    </label>
                    <input
                        type="datetime-local"
                        name="event_time"
                        value="{{ old('event_time') }}"
                        required
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5
                        focus:ring-2 focus:ring-pink-200 focus:border-pink-300
                        transition"
                    >
                </div>
            </div>

            <!-- RIGHT COLUMN -->
            <div class="space-y-6">

                <!-- ORGANIZER NAME -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Organizer Name
                    </label>
                    <input
                        type="text"
                        name="organizer_name"
                        value="{{ old('organizer_name') }}"
                        placeholder="e.g. John Doe"
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5
                        focus:ring-2 focus:ring-pink-200 focus:border-pink-300
                        transition"
                    >
                </div>

                <!-- ORGANIZER CONTACT -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Organizer Contact
                    </label>
                    <input
                        type="text"
                        name="organizer_contact_number"
                        value="{{ old('organizer_contact_number') }}"
                        placeholder="e.g. 081234567890"
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5
                        focus:ring-2 focus:ring-pink-200 focus:border-pink-300
                        transition"
                    >
                </div>

                <!-- DESCRIPTION -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Description (optional)
                    </label>
                    <textarea
                        name="description"
                        rows="5"
                        placeholder="Tell us what this event is about..."
                        class="w-full rounded-xl border-gray-300 px-4 py-2.5
                        focus:ring-2 focus:ring-pink-200 focus:border-pink-300
                        transition"
                    >{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- HIDDEN ONSITE FIELD -->
            <input type="hidden" name="is_onsite" :value="isOnsite ? 1 : 0">

            <!-- ACTIONS -->
            <div class="md:col-span-2 mt-6 space-y-4">

                <button
                    type="submit"
                    class="w-full py-3 rounded-full
                    bg-[#B22D30] text-white font-semibold
                    hover:bg-[#731e20]
                    transition transform hover:-translate-y-0.5 shadow"
                >
                    Submit Request 🚀
                </button>

                <a
                    href="{{ route('users.events.index') }}"
                    class="block text-center text-sm text-gray-500 hover:text-pink-500 transition"
                >
                    ← Back to My Requests
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
