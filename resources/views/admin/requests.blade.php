@extends('layouts.admin')

@section('admin-content')
<div class="container mx-auto mt-10">
    <h1 class="text-3xl font-bold mb-6">Event Requests</h1>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($requests->isEmpty())
        <p class="text-gray-600">No event requests available.</p>
    @else
        <div class="overflow-x-auto bg-white shadow rounded-lg p-4">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b bg-gray-100">
                        <th class="p-3 font-semibold text-left">Event Name</th>
                        <th class="p-3 font-semibold text-left">Event Type</th>
                        <th class="p-3 font-semibold text-left">Location</th>

                        <th class="p-3 font-semibold text-left">Event Date + Time</th>

                        <th class="p-3 font-semibold text-left">Organizer</th>
                        <th class="p-3 font-semibold text-left">Contact Number</th>
                        <th class="p-3 font-semibold text-left">Is Onsite?</th>
                        <th class="p-3 font-semibold text-left">Submitted By</th>
                        <th class="p-3 font-semibold text-left">Status</th>
                        <th class="p-3 font-semibold text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($requests as $req)
                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-3">{{ $req->event_name }}</td>
                            <td class="p-3">{{ $req->event_type }}</td>

                            <td class="p-3">
                                {{ $req->is_onsite ? $req->location : 'Online' }}
                            </td>

                            <td class="p-3">
                                {{ $req->event_date->format('d M Y') }}<br>
                                <span class="text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($req->event_time)->format('H:i') }}
                                </span>
                            </td>

                            <td class="p-3">{{ $req->organizer_name ?? '-' }}</td>
                            <td class="p-3">{{ $req->organizer_contact_number ?? '-' }}</td>
                            <td class="p-3">{{ $req->is_onsite ? 'Yes' : 'No' }}</td>

                            <td class="p-3">{{ $req->user->name ?? 'Unknown User' }}</td>

                            {{-- STATUS --}}
                            <td class="p-3">
                                @if ($req->status === 'pending')
                                    <span class="px-3 py-1 text-sm bg-yellow-200 text-yellow-800 rounded">
                                        Pending
                                    </span>
                                @elseif ($req->status === 'approved')
                                    <span class="px-3 py-1 text-sm bg-green-200 text-green-800 rounded">
                                        Approved
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-sm bg-red-200 text-red-800 rounded">
                                        Rejected
                                    </span>
                                @endif
                            </td>

                            {{-- ACTIONS --}}
                            <td class="p-3 text-center flex gap-2 justify-center">
                                <form action="{{ route('admin.requests.approve', $req->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-1 rounded">
                                        Approve
                                    </button>
                                </form>

                                <form action="{{ route('admin.requests.reject', $req->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded">
                                        Reject
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
