<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Event Requests</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen py-10">

    <div class="max-w-5xl mx-auto bg-white shadow p-8 rounded-lg">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">My Event Requests</h1>

            <a href="{{ route('users.events.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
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
                        <th class="p-3 border-b">Time</th>
                        <th class="p-3 border-b">Organizer Name</th>
                        <th class="p-3 border-b">Organizer Contact</th>
                        <th class="p-3 border-b">Status</th>
                        <th class="p-3 border-b">Requested At</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($requests as $request)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $request->event_name }}</td>
                            <td class="p-3">{{ $request->event_type }}</td>
                            <td class="p-3">{{ $request->location }}</td>
                            <td class="p-3">{{ $request->event_time }}</td>
                            <td class="p-3">{{ $request->organizer_name ?? '-' }}</td>
                            <td class="p-3">{{ $request->organizer_contact_number ?? '-' }}</td>

                            <td class="p-3">
                                @if ($request->status === 'pending')
                                    <span class="px-3 py-1 text-sm bg-yellow-200 text-yellow-800 rounded">Pending</span>
                                @elseif ($request->status === 'approved')
                                    <span class="px-3 py-1 text-sm bg-green-200 text-green-800 rounded">Approved</span>
                                @else
                                    <span class="px-3 py-1 text-sm bg-red-200 text-red-800 rounded">Rejected</span>
                                @endif
                            </td>

                            <td class="p-3">{{ $request->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-6 text-center text-gray-500">
                                You have not made any event requests yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
