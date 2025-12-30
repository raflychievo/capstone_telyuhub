@extends('layouts.users')

@section('users-content')
<div class="min-h-screen bg-gray-100 py-12">

    <div class="max-w-7xl mx-auto px-6">

        <!-- HEADER -->
        <div class="bg-white rounded-3xl shadow-lg p-8">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <h1 class="text-3xl font-bold text-gray-800">
                    My Event Requests ✨
                </h1>

                <a
                    href="{{ route('users.events.create') }}"
                    class="inline-flex items-center gap-2
                    bg-[#B22D30] hover:bg-[#731e20]
                    transition text-white font-semibold
                    rounded-full shadow
                    py-2.5 px-6
                    transform hover:-translate-y-0.5"
                >
                    + Request New Event
                </a>
            </div>

            <!-- SUCCESS ALERT -->
            @if (session('success'))
                <div class="mb-6 px-5 py-3 rounded-2xl bg-green-100 text-green-700 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- TABLE WRAPPER -->
            <div class="overflow-x-auto rounded-2xl border border-gray-100">

                <table class="w-full text-sm">
                    <!-- TABLE HEADER -->
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-4 text-left font-semibold">Event</th>
                            <th class="p-4 text-left font-semibold">Type</th>
                            <th class="p-4 text-left font-semibold">Location</th>
                            <th class="p-4 text-left font-semibold">Time</th>
                            <th class="p-4 text-left font-semibold">Organizer</th>
                            <th class="p-4 text-left font-semibold">Contact</th>
                            <th class="p-4 text-left font-semibold">Status</th>
                            <th class="p-4 text-left font-semibold">Posted</th>
                            <th class="p-4 text-left font-semibold">Requested</th>
                            <th class="p-4 text-center font-semibold">Action</th>
                        </tr>
                    </thead>

                    <!-- TABLE BODY -->
                    <tbody>
                        @forelse ($requests as $request)
                            <tr
                                class="border-t hover:bg-pink-50/40 transition"
                            >
                                <td class="p-4 font-medium text-gray-800">
                                    {{ $request->event_name }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $request->event_type }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $request->location }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $request->event_time }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $request->organizer_name ?? '—' }}
                                </td>

                                <td class="p-4 text-gray-600">
                                    {{ $request->organizer_contact_number ?? '—' }}
                                </td>

                                <!-- STATUS -->
                                <td class="p-4">
                                    @if ($request->status === 'pending')
                                        <span class="px-4 py-1 rounded-full text-xs font-semibold
                                        bg-yellow-100 text-yellow-700">
                                            Pending ⏳
                                        </span>
                                    @elseif ($request->status === 'approved')
                                        <span class="px-4 py-1 rounded-full text-xs font-semibold
                                        bg-green-100 text-green-700">
                                            Approved ✔
                                        </span>
                                    @else
                                        <span class="px-4 py-1 rounded-full text-xs font-semibold
                                        bg-red-100 text-red-600">
                                            Rejected ✖
                                        </span>
                                    @endif
                                </td>

                                <!-- POSTED -->
                                <td class="p-4">
                                    @if ($request->is_posted)
                                        <span class="px-4 py-1 rounded-full text-xs font-semibold
                                        bg-green-100 text-green-700">
                                            Posted 🟢
                                        </span>
                                    @else
                                        <span class="px-4 py-1 rounded-full text-xs font-semibold
                                        bg-gray-200 text-gray-600">
                                            Not Yet
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4 text-gray-500">
                                    {{ $request->created_at->format('d M Y') }}
                                </td>

                                <!-- ACTION -->
                                <td class="p-4 text-center">
                                    @if ($request->status === 'approved' && !$request->is_posted)
                                        <a
                                            href="{{ route('users.events.publish.form', $request->id) }}"
                                            class="inline-block
                                            px-4 py-1.5 rounded-full text-xs font-semibold
                                            bg-blue-500 text-white
                                            hover:bg-blue-600 hover:shadow
                                            transition transform hover:-translate-y-0.5"
                                        >
                                            Publish 🚀
                                        </a>
                                    @elseif ($request->is_posted)
                                        <span class="text-green-700 text-xs font-semibold">
                                            Live 🎉
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-xs">
                                            No Action
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="p-10 text-center text-gray-500">
                                    You haven’t requested any events yet 😴
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
@endsection
