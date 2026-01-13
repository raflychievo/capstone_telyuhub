@extends('layouts.admin')

@section('title', 'Admin | Posted Events')

@section('admin-content')
<div>
    {{-- Flash Message --}}
    @if(session('success'))
        <div
            id="flash-message"
            class="mb-6 p-4 rounded bg-green-100 text-green-800 text-sm font-medium"
        >
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-10">
        <h1 class="text-2xl font-bold mb-6">
            Posted Events
        </h1>

        <div class="flex items-center gap-3">
            <span class="px-5 py-2 rounded-full text-sm font-bold
                         bg-linear-to-r from-indigo-100 to-purple-100
                         text-indigo-700 shadow">
                🚀 {{ $events->count() }} Events Live
            </span>
        </div>
    </div>

    @if($events->count())
        <div class="max-h-[600px] overflow-y-auto overflow-x-auto bg-white shadow rounded-2xl p-4">
            <table class="w-full min-w-max border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 text-sm uppercase">
                        <th class="p-3 text-left">Event Name</th>
                        <th class="p-3 text-left">Organizer Name</th>
                        <th class="p-3 text-left">Date & Time</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    @foreach($events as $event)
                        <tr id="event-{{ $event->id }}" class="hover:bg-slate-50 transition">
                            <td class="p-3 font-medium whitespace-normal break-words max-w-xs text-gray-800 transition">
                                {{ $event->event_name }}
                            </td>

                            <td class="p-3 text-gray-600">
                                {{ $event->organizer_name }}
                            </td>

                            <td class="p-3 text-gray-500">
                                {{ \Carbon\Carbon::parse($event->event_time)->format('d M Y • H:i') }}
                            </td>

                            <td class="p-3 text-center">
                                <form action="{{ route('admin.events.delete', $event->id) }}" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this event?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex items-center gap-2
                                               px-4 py-2 rounded-xl text-xs font-medium
                                               bg-red-200 text-red-700
                                               hover:bg-red-400 hover:text-white
                                               shadow transition">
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
        <p class="text-gray-600">
            No events have been posted yet.
        </p>
    @endif
</div>

@endsection
