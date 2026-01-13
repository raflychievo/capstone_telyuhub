@extends('layouts.admin')

@section('title', 'Admin | Events Edit Requests')

@section('admin-content')
<div x-data="editRequestsAdmin()">
    <h1 class="text-2xl font-bold mb-6">Edit Requests</h1>

    <div id="flash-message"
         class="hidden fixed top-4 left-1/2 -translate-x-1/2 bg-green-100 text-green-800 p-3 rounded z-50">
    </div>

    @if ($requests->isEmpty())
        <p class="text-gray-600">No edit requests available.</p>
    @else
        <div class="max-h-[600px] overflow-y-auto overflow-x-auto bg-white shadow rounded-2xl p-4">
            <table class="w-full min-w-max border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 text-sm uppercase">
                        <th class="p-3 text-left">Event Name</th>
                        <th class="p-3 text-left">Type</th>
                        <th class="p-3 text-left">Location</th>
                        <th class="p-3 text-left">Date & Time</th>
                        <th class="p-3 text-left">Organizer</th>
                        <th class="p-3 text-left">Contact</th>
                        <th class="p-3 text-left">Submitted By</th>
                        <th class="p-3 text-left">Supporting Docs</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    @foreach ($requests as $req)
                        @php
                            $hasPendingChanges =
                                $req->pending_event_name ||
                                $req->pending_event_type ||
                                $req->pending_location ||
                                $req->pending_event_date ||
                                $req->pending_event_time ||
                                $req->pending_organizer_name ||
                                $req->pending_organizer_contact_number ||
                                $req->pending_supporting_doc_1 ||
                                $req->pending_supporting_doc_2;
                        @endphp

                        <tr id="event-{{ $req->id }}" class="hover:bg-slate-50 transition">
                            <td class="p-3 font-medium whitespace-normal break-words max-w-xs">
                                {{ $req->event_name }}
                                @if($req->pending_event_name)
                                    <div class="text-sm text-blue-600">
                                        Pending: {{ $req->pending_event_name }}
                                    </div>
                                @endif
                            </td>

                            <td class="p-3">
                                {{ $req->event_type === 'other' ? $req->event_type_other : ucfirst($req->event_type) }}
                                @if($req->pending_event_type)
                                    <div class="text-sm text-blue-600">
                                        Pending: {{ $req->pending_event_type }}
                                    </div>
                                @endif
                            </td>

                            <td class="p-3">
                                @if($req->is_onsite && $req->location)
                                    {{ $req->location }}
                                @else
                                    <span class="text-blue-600 font-medium">Online</span>
                                @endif
                                @if($req->pending_location)
                                    <div class="text-sm text-blue-600">
                                        Pending: {{ $req->pending_location }}
                                    </div>
                                @endif
                            </td>

                            <td class="p-3">
                                {{ optional($req->event_date)->format('d M Y') ?? '-' }} •
                                {{ optional($req->event_time)->format('H:i') ?? '-' }}
                                @if($req->pending_event_date || $req->pending_event_time)
                                    <div class="text-sm text-blue-600">
                                        Pending: {{ \Carbon\Carbon::parse($req->pending_event_date)->format('d M Y') }} •
                                        {{ \Carbon\Carbon::parse($req->pending_event_time)->format('H:i') }}
                                    </div>
                                @endif
                            </td>

                            <td class="p-3">
                                {{ $req->organizer_name ?? '-' }}
                                @if($req->pending_organizer_name)
                                    <div class="text-sm text-blue-600">
                                        Pending: {{ $req->pending_organizer_name }}
                                    </div>
                                @endif
                            </td>

                            <td class="p-3">
                                {{ $req->organizer_contact_number ?? '-' }}
                                @if($req->pending_organizer_contact_number)
                                    <div class="text-sm text-blue-600">
                                        Pending: {{ $req->pending_organizer_contact_number }}
                                    </div>
                                @endif
                            </td>

                            <td class="p-3">
                                {{ $req->user->name ?? 'Unknown' }}
                            </td>

                            <td class="p-3">
                                @if($req->supporting_doc_1)
                                    <a href="{{ asset('storage/' . $req->supporting_doc_1) }}" target="_blank" class="text-blue-600 hover:underline">Doc 1</a>
                                @endif
                                @if($req->supporting_doc_2)
                                    <a href="{{ asset('storage/' . $req->supporting_doc_2) }}" target="_blank" class="ml-2 text-blue-600 hover:underline">Doc 2</a>
                                @endif
                                @if($req->pending_supporting_doc_1 || $req->pending_supporting_doc_2)
                                    <div class="text-sm text-blue-600 mt-1">
                                        Pending:
                                        @if($req->pending_supporting_doc_1)
                                            <a href="{{ asset('storage/' . $req->pending_supporting_doc_1) }}" target="_blank" class="hover:underline">Doc 1</a>
                                        @endif
                                        @if($req->pending_supporting_doc_2)
                                            <a href="{{ asset('storage/' . $req->pending_supporting_doc_2) }}" target="_blank" class="ml-1 hover:underline">Doc 2</a>
                                        @endif
                                    </div>
                                @endif
                            </td>

                            <td class="p-3 text-center">
                                @if($hasPendingChanges)
                                    <div class="flex justify-center gap-2">
                                        <form action="{{ route('admin.editRequests.approve', $req->id) }}" method="POST">
                                            @csrf
                                            <button class="bg-green-200 text-green-700 hover:bg-green-400 px-4 py-2 rounded-xl text-xs shadow transition">
                                                Approve
                                            </button>
                                        </form>

                                        <button type="button"
                                                @click="showRejectForm({{ $req->id }})"
                                                class="bg-red-200 hover:bg-red-400 text-red-700 px-4 py-2 rounded-xl text-xs shadow transition">
                                            Reject
                                        </button>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs font-medium">No Actions</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            {{-- Inline Reject Form --}}
            <div x-show="rejectFormId !== null" x-cloak class="mt-4 p-4 border border-red-300 rounded bg-red-50">
                <form :action="`/admin/edit-requests/${rejectFormId}/reject`" method="POST">
                    @csrf
                    <div class="flex items-center gap-2">
                        <input
                            type="text"
                            name="edit_rejection_reason"
                            placeholder="Enter rejection reason"
                            required
                            class="flex-1 border rounded px-3 py-2"
                        >
                        <button type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Submit
                        </button>
                        <button type="button"
                                @click="cancelRejectForm()"
                                class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>

        </div>
    @endif
</div>
@endsection
