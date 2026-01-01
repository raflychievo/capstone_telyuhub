    @extends('layouts.settings')

    @section('settings-content')
    <div class="my-10">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">My Event Requests</h1>

            <a href="{{ route('users.events.create') }}"
                class="bg-[#B22D30] hover:bg-[#731e20] transition text-white rounded shadow py-2 px-6">
                + Request New Event
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="p-3 border-b">Event Name</th>
                        <th class="p-3 border-b">Type</th>
                        <th class="p-3 border-b">Location</th>
                        <th class="p-3 border-b">Event Time</th>
                        <th class="p-3 border-b">Organizer Name</th>
                        <th class="p-3 border-b">Organizer Contact</th>
                        <th class="p-3 border-b">Status</th>
                        <th class="p-3 border-b">Posted?</th>
                        <th class="p-3 border-b">Requested At</th>
                        <th class="p-3 border-b">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($requests as $request)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $request->event_name }}</td>
                            <td class="p-3">{{ $request->event_type }}</td>
                            <td class="p-3">
                                @if ($request->is_onsite && !empty($request->location))
                                    {{ $request->location }}
                                @else
                                    <span class="text-blue-600 font-medium">Online</span>
                                @endif
                            </td>

                            <td class="p-3">
                                {{ $request->event_date_time->format('d M Y • H:i') }}
                            </td>
                            <td class="p-3">{{ $request->organizer_name ?? '-' }}</td>
                            <td class="p-3">{{ $request->organizer_contact_number ?? '-' }}</td>

                            {{-- STATUS --}}
                            <td class="p-3">
                                @if ($request->status === 'pending')
                                    <span class="px-3 py-1 text-sm bg-yellow-200 text-yellow-800 rounded">Pending</span>
                                @elseif ($request->status === 'approved')
                                    <span class="px-3 py-1 text-sm bg-green-200 text-green-800 rounded">Approved</span>
                                @else
                                    <span class="px-3 py-1 text-sm bg-red-200 text-red-800 rounded">Rejected</span>
                                @endif
                            </td>

                            {{-- POSTED INDICATOR --}}
                            <td class="p-3">
                                @if ($request->is_posted)
                                    <span class="px-3 py-1 bg-green-200 text-green-800 rounded text-sm">
                                        Posted
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-200 text-red-800 rounded text-sm">
                                        Not Posted
                                    </span>
                                @endif
                            </td>

                            <td class="p-3">{{ $request->created_at->format('d M Y') }}</td>

                            {{-- ACTIONS --}}
                            <td class="p-3">
                                {{-- Only allow publish if approved & not yet posted --}}
                                @if ($request->status === 'approved' && !$request->is_posted)
                                    <a href="{{ route('users.events.publish.form', $request->id) }}"
                                        class="px-3 py-1 bg-blue-600 text-white rounded text-sm">
                                        Publish Event
                                    </a>
                                @elseif ($request->is_posted)
                                    <span class="text-green-700 text-sm font-semibold">
                                        Already Posted
                                    </span>
                                @else
                                    <span class="text-gray-400 text-sm">No Action</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="p-6 text-center text-gray-500">
                                You have not made any event requests yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @endsection
