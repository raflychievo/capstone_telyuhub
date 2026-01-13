@php
use Carbon\Carbon;
@endphp

@extends('layouts.settings')

@section('settings-content')
<div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded">
            {{ session('error') }}
        </div>
    @endif

    <h1 class="text-2xl font-bold mb-6">My Edit Requests</h1>

    <div class="max-h-[600px] overflow-y-auto overflow-x-auto bg-white shadow rounded-2xl p-4">
        <table class="w-full min-w-max border-collapse wrap-5">
            <thead>
                <tr class="bg-slate-100 text-slate-600 text-sm uppercase">
                    <th class="p-3 border-b">Event Name</th>
                    <th class="p-3 border-b">Type</th>
                    <th class="p-3 border-b">Location</th>
                    <th class="p-3 border-b">Event Time</th>
                    <th class="p-3 border-b">Organizer Name</th>
                    <th class="p-3 border-b">Organizer Contact</th>
                    <th class="p-3 border-b">Event Request Status</th>
                    <th class="p-3 border-b">Posted?</th>
                    <th class="p-3 border-b">Requested At</th>
                    <th class="p-3 border-b">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-200">
                @forelse ($requests as $request)
                    @if($request->status === 'approved')
                        <tr class="hover:bg-slate-50 transition">

                            {{-- Event Name --}}
                            <td class="p-3 font-medium whitespace-normal break-words max-w-xs">
                                {{ $request->event_name }}
                                @if($request->edit_request_pending && $request->pending_event_name)
                                    <div class="text-sm text-blue-600">Pending: {{ $request->pending_event_name }}</div>
                                @endif
                            </td>

                            {{-- Type --}}
                            <td class="p-3">
                                {{ $request->event_type === 'other' ? $request->event_type_other : ucfirst($request->event_type) }}
                                @if($request->edit_request_pending && $request->pending_event_type)
                                    <div class="text-sm text-blue-600">Pending: {{ $request->pending_event_type }}</div>
                                @endif
                            </td>

                            {{-- Location --}}
                            <td class="p-3">
                                @if ($request->is_onsite && $request->location)
                                    {{ $request->location }}
                                @else
                                    <span class="text-blue-600 font-medium">Online</span>
                                @endif
                                @if($request->edit_request_pending && $request->pending_location)
                                    <div class="text-sm text-blue-600">Pending: {{ $request->pending_location }}</div>
                                @endif
                            </td>

                            {{-- Event Date & Time --}}
                            @php
                                $eventDate = Carbon::parse($request->event_date)->format('d M Y');
                                $eventTime = Carbon::parse($request->event_time)->format('H:i');
                                $pendingDate = $request->pending_event_date ? Carbon::parse($request->pending_event_date)->format('d M Y') : null;
                                $pendingTime = $request->pending_event_time ? Carbon::parse($request->pending_event_time)->format('H:i') : null;
                            @endphp
                            <td class="p-3">
                                {{ $eventDate }} • {{ $eventTime }}
                                @if($request->edit_request_pending && $pendingDate && $pendingTime)
                                    <div class="text-sm text-blue-600">Pending: {{ $pendingDate }} • {{ $pendingTime }}</div>
                                @endif
                            </td>

                            {{-- Organizer Name --}}
                            <td class="p-3">
                                {{ $request->organizer_name ?? '-' }}
                                @if($request->edit_request_pending && $request->pending_organizer_name)
                                    <div class="text-sm text-blue-600">Pending: {{ $request->pending_organizer_name }}</div>
                                @endif
                            </td>

                            {{-- Organizer Contact --}}
                            <td class="p-3">
                                {{ $request->organizer_contact_number ?? '-' }}
                                @if($request->edit_request_pending && $request->pending_organizer_contact_number)
                                    <div class="text-sm text-blue-600">Pending: {{ $request->pending_organizer_contact_number }}</div>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="p-3">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-200 text-yellow-800',
                                        'approved' => 'bg-green-200 text-green-800',
                                        'rejected' => 'bg-red-200 text-red-800',
                                    ];
                                @endphp
                                <span class="px-3 py-1 text-sm rounded {{ $statusClasses[$request->status] ?? 'bg-gray-200 text-gray-800' }}">
                                    {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                </span>
                            </td>

                            {{-- Posted --}}
                            <td class="p-3">
                                @if ($request->is_posted)
                                    <span class="px-3 py-1 bg-green-200 text-green-800 rounded text-sm">Posted</span>
                                @else
                                    <span class="px-3 py-1 bg-red-200 text-red-800 rounded text-sm">Not Posted</span>
                                @endif
                            </td>

                            {{-- Requested At --}}
                            <td class="p-3">{{ $request->created_at->format('d M Y') }}</td>

                            {{-- Action --}}
                            <td class="p-3">
                                @if($request->edit_request_pending)
                                    <span class="px-3 py-1 bg-blue-200 text-blue-800 rounded text-sm">Requested</span>
                                @elseif($request->edit_rejection_reason)
                                    <div class="text-red-700 text-sm font-medium mb-2">
                                        Rejected: {{ $request->edit_rejection_reason }}
                                    </div>
                                    <a href="{{ route('users.events.edit.request', $request->id) }}"
                                    class="px-4 py-2 bg-blue-200 text-blue-700 rounded hover:bg-blue-400 hover:text-white text-xs font-medium transition">
                                        Edit Request
                                    </a>
                                @else
                                    {{-- Optional: show last approved edit info --}}
                                    @if($request->last_edit_request_at)
                                        <div class="text-sm text-green-600 mb-1">
                                            Last edit approved: {{ Carbon::parse($request->last_edit_request_at)->format('d M Y') }}
                                        </div>
                                    @endif
                                    <a href="{{ route('users.events.edit.request', $request->id) }}"
                                        class="px-4 py-2 bg-blue-200 text-blue-700 rounded hover:bg-blue-400 hover:text-white text-xs font-medium transition">
                                        Edit Request
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="10" class="p-6 text-center text-gray-500">
                            No events available for editing.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
