@extends('layouts.settings')

@section('settings-content')
<div
    x-data="{
        isOnsite: {{ old('is_onsite', 1) }} == 1,
        eventType: '{{ old('event_type', 'Seminar') }}'
    }"
>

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

    <div class="max-h-[600px] overflow-y-auto overflow-x-auto bg-white shadow rounded-2xl p-4">
        <form
            action="{{ route('users.events.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            {{-- ================= EVENT DETAILS ================= --}}
            <p class="text-slate-600 text-sm font-semibold mt-3 mb-6">
                Enter your event details below:
            </p>

            <div class="grid grid-cols-2 gap-4">

                {{-- Event Name --}}
                <div>
                    <label class="text-sm block font-medium mb-1">Event Name *</label>
                    <input
                        type="text"
                        name="event_name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                        value="{{ old('event_name') }}"
                        required
                    >
                </div>

                {{-- Event Category --}}
                <div>
                    <label class="text-sm block font-medium mb-1">Event Category *</label>
                    <select
                        name="event_category"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                        required
                    >
                        <option value="">Select category</option>
                        <option value="campus" {{ old('event_category') == 'campus' ? 'selected' : '' }}>
                            Campus Event
                        </option>
                        <option value="student_organization" {{ old('event_category') == 'student_organization' ? 'selected' : '' }}>
                            Student Organization
                        </option>
                        <option value="ukm" {{ old('event_category') == 'ukm' ? 'selected' : '' }}>
                            UKM
                        </option>
                    </select>
                </div>

                {{-- Event Type Selector --}}
                <div>
                    <label class="text-sm block font-medium mb-1">Event Type *</label>
                    <select
                        x-model="eventType"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                        required
                    >
                        @foreach (['Seminar', 'Workshop', 'Webinar', 'Competition', 'Other'] as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Custom Event Type --}}
                <div x-show="eventType === 'Other'" x-cloak>
                    <label class="text-sm block font-medium mb-1">Enter Event Type *</label>
                    <input
                        type="text"
                        name="event_type"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                        x-bind:required="eventType === 'Other'"
                        value="{{ old('event_type') }}"
                    >
                </div>

                {{-- Auto-filled Event Type --}}
                <input
                    type="hidden"
                    name="event_type"
                    x-bind:value="eventType !== 'Other' ? eventType : ''"
                >
            </div>

            <hr class="border-gray-200 border mt-8">

            {{-- ================= ORGANIZER DETAILS ================= --}}
            <p class="text-slate-600 text-sm font-semibold mt-3 mb-6">
                Enter the organization details:
            </p>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm block font-medium mb-1">Organizer Name / Organization *</label>
                    <input
                        type="text"
                        name="organizer_name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                        value="{{ old('organizer_name') }}"
                        required
                    >
                </div>

                <div>
                    <label class="text-sm block font-medium mb-1">Organizer Contact Number *</label>
                    <input
                        type="text"
                        name="organizer_contact_number"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                        value="{{ old('organizer_contact_number') }}"
                        required
                    >
                </div>
            </div>

            <hr class="border-gray-200 border mt-8">

            {{-- ================= SCHEDULE & LOCATION ================= --}}
            <p class="text-slate-600 text-sm font-semibold mt-3 mb-6">
                Enter the event schedule and location details:
            </p>

            <div class="grid grid-cols-2 gap-4">

                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <label class="text-sm block font-medium mb-1">Event Date *</label>
                        <input
                            type="date"
                            name="event_date"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                            value="{{ old('event_date') }}"
                            required
                        >
                    </div>

                    <div class="flex items-center mt-6">
                        <input
                            type="checkbox"
                            x-model="isOnsite"
                            class="rounded border-gray-300 mr-2"
                        >
                        <span class="font-semibold">Event is Onsite *</span>
                    </div>

                    <div>
                        <label class="text-sm block font-medium mb-1">Event Time *</label>
                        <input
                            type="time"
                            name="event_time"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                            value="{{ old('event_time') }}"
                            required
                        >
                    </div>

                    <div x-show="isOnsite" x-cloak>
                        <label class="text-sm block font-medium mb-1">Location *</label>
                        <input
                            type="text"
                            name="location"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                            value="{{ old('location') }}"
                            x-bind:required="isOnsite"
                        >
                    </div>
                </div>

                <div>
                    <label class="text-sm block font-medium mb-1">Description *</label>
                    <textarea
                        name="description"
                        rows="4"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition resize-none"
                        required
                    >{{ old('description') }}</textarea>
                </div>
            </div>

            <hr class="border-gray-200 border mt-8">

            {{-- ================= SUPPORTING DOCS ================= --}}
            <p class="text-slate-600 text-sm font-semibold mt-3 mb-6">
                Upload any supporting documents:
            </p>

            <input
                type="file"
                name="supporting_docs[]"
                multiple
                accept=".pdf,.jpg,.jpeg,.png"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:bg-gray-100 focus:outline-none transition"
                required
            >

            <input type="hidden" name="is_onsite" x-bind:value="isOnsite ? 1 : 0">

            <button
                type="submit"
                class="w-full mt-8 bg-[#B22D30] hover:bg-[#731e20] text-white py-2 rounded transition"
            >
                Submit Request
            </button>

        </form>
    </div>
</div>
@endsection
