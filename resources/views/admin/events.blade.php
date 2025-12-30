@extends('layouts.admin')

@section('admin-content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">Posted Events</h1>
            <p class="text-gray-500 mt-1">Manage all events that are already published</p>
        </div>
        <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full text-sm font-semibold">
            Total: {{ $events->count() }} Events
        </span>
    </div>

    @if($events->count())
        <div class="overflow-x-auto bg-white rounded-2xl shadow-lg">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-left">
                        <th class="px-6 py-4">Event Name</th>
                        <th class="px-6 py-4">Organizer</th>
                        <th class="px-6 py-4">Time</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $event->event_name }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $event->organizer_name }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ \Carbon\Carbon::parse($event->event_time)->format('d M Y • H:i') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.events.delete', $event->id) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this event?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="inline-flex items-center gap-2 bg-red-500 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-red-600 active:scale-95 transition">
                                        🗑 Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-md p-10 text-center">
            <div class="text-6xl mb-4">😴</div>
            <h2 class="text-xl font-bold text-gray-700 mb-2">No Events Yet</h2>
            <p class="text-gray-500">Looks like no events have been posted. Check back later!</p>
        </div>
    @endif
</div>
@endsection
