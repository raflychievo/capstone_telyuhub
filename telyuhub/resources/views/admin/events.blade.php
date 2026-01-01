@extends('layouts.admin')

@section('admin-content')
<div class="container mx-auto py-10">
    <h1 class="text-2xl font-bold mb-6">Posted Events</h1>

    @if($events->count())
        <table class="w-full table-auto border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2">Event Name</th>
                    <th class="px-4 py-2">Organizer</th>
                    <th class="px-4 py-2">Time</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $event)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $event->event_name }}</td>
                        <td class="px-4 py-2">{{ $event->organizer_name }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($event->event_time)->format('d M Y - H:i') }}</td>
                        <td class="px-4 py-2">
                            <form action="{{ route('admin.events.delete', $event->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-4 py-1 rounded hover:bg-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No posted events yet.</p>
    @endif
</div>
@endsection
