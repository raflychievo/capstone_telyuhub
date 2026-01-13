@extends('layouts.admin')

@section('admin-content')
<div class="h-full flex flex-col">
    <h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-5 grid-rows-4 gap-6 flex-1 min-h-0">

        {{-- Event Timeline Overview --}}
        <div class="col-span-3 row-span-2 bg-white rounded-2xl shadow p-6 flex flex-col min-h-0">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-slate-700">Approved Event Timeline Overview</h2>
                <button
                    id="toggleChartMode"
                    class="px-4 py-1.5 bg-gray-100 rounded-lg text-sm font-semibold hover:bg-gray-200 transition"
                >
                    View 12-Month
                </button>
            </div>

            <div class="flex-1 h-full">
                <canvas
                    id="eventTimelineChart"
                    data-all="{{ $eventDateStats['all'] }}"
                    data-past="{{ $eventDateStats['past'] }}"
                    data-next7="{{ $eventDateStats['next7'] }}"
                    data-next30="{{ $eventDateStats['next30'] }}"
                    data-monthly='@json($monthlyCounts)'>
                </canvas>
            </div>
        </div>

        {{-- Event Requests Doughnut Chart --}}
        <div class="col-span-2 row-span-2 bg-white rounded-2xl shadow p-6 flex flex-col min-h-0">
            <h2 class="text-lg font-semibold text-slate-700 mb-4 shrink-0">Event Requests Status</h2>

            <div class="flex flex-1 min-h-0 gap-6">
                <div class="flex-1 relative min-h-0">
                    <canvas
                        id="eventRequestChart"
                        class="w-full h-full"
                        data-pending="{{ $eventRequestStats['pending'] }}"
                        data-approved="{{ $eventRequestStats['approved'] }}"
                        data-rejected="{{ $eventRequestStats['rejected'] }}">
                    </canvas>
                </div>

                <div class="flex flex-col justify-center gap-3 text-sm text-slate-700 shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                        <span>Pending</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                        <span>Approved</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
                        <span>Rejected</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Latest Activity --}}
        <div class="col-start-3 col-span-3 row-span-2 bg-white rounded-2xl shadow p-6 flex flex-col min-h-0">
            <h2 class="text-lg font-semibold text-slate-700 mb-4">Latest Activity (All)</h2>

            <div class="flex-1 overflow-y-auto min-h-0 space-y-2">
                @forelse ($logs as $log)
                    <div class="flex items-start gap-3 p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                        <div class="shrink-0">
                            @php
                                $iconMap = [
                                    'submit_event_request' => ['icon' => '📝', 'bg' => 'bg-blue-100', 'label' => 'Submitted Event'],
                                    'approve_event_request' => ['icon' => '✅', 'bg' => 'bg-green-100', 'label' => 'Approved Event'],
                                    'reject_event_request' => ['icon' => '❌', 'bg' => 'bg-red-100', 'label' => 'Rejected Event'],
                                    'delete_event'         => ['icon' => '🗑️', 'bg' => 'bg-gray-100', 'label' => 'Deleted Event'],
                                    'publish_event'        => ['icon' => '📢', 'bg' => 'bg-green-100', 'label' => 'Published Event'],
                                    'submit_edit_request'  => ['icon' => '✏️', 'bg' => 'bg-yellow-100', 'label' => 'Requested Edit'],
                                    'approve_edit_request' => ['icon' => '✅', 'bg' => 'bg-green-100', 'label' => 'Approved Edit'],
                                    'reject_edit_request'  => ['icon' => '❌', 'bg' => 'bg-red-100', 'label' => 'Rejected Edit'],
                                ];
                                $iconData = $iconMap[$log->action] ?? ['icon' => 'ℹ️', 'bg' => 'bg-gray-100', 'label' => ucfirst(str_replace('_',' ',$log->action))];
                            @endphp
                            <div class="w-10 h-10 flex items-center justify-center rounded-full {{ $iconData['bg'] }} text-lg">
                                {{ $iconData['icon'] }}
                            </div>
                        </div>

                        <div class="flex-1">
                            <p class="text-gray-800">
                                <span class="font-semibold">{{ $log->user->name ?? 'Unknown User' }}</span>
                                {{ $iconData['label'] }}
                                @if($log->event)
                                    <span class="font-medium">"{{ $log->event->event_name }}"</span>
                                @endif
                            </p>
                            <p class="text-gray-500 text-xs mt-1">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 mt-4">No activity yet.</p>
                @endforelse
            </div>
        </div>

        <div class="col-start-1 row-start-3 col-span-2 row-span-2 bg-white rounded-2xl shadow p-6 flex flex-col min-h-0">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-slate-700 shrink-0">
                    Events by Type
                </h2>
                <button
                    id="togglePostedApproved"
                    class="px-3 py-1.5 bg-gray-100 rounded-lg text-sm font-semibold hover:bg-gray-200 transition"
                >
                    View All Approved
                </button>
            </div>

            <div class="flex flex-1 min-h-0 gap-6">
                <div class="flex-1 relative min-h-0">
                    <canvas
                        id="postedEventChart"
                        data-seminar-posted="{{ $postedEventStats['Seminar'] ?? 0 }}"
                        data-webinar-posted="{{ $postedEventStats['Webinar'] ?? 0 }}"
                        data-workshop-posted="{{ $postedEventStats['Workshop'] ?? 0 }}"
                        data-competition-posted="{{ $postedEventStats['Competition'] ?? 0 }}"
                        data-others-posted="{{ $postedEventStats['Others'] ?? 0 }}"
                        data-seminar-approved="{{ $approvedEventStats['Seminar'] ?? 0 }}"
                        data-webinar-approved="{{ $approvedEventStats['Webinar'] ?? 0 }}"
                        data-workshop-approved="{{ $approvedEventStats['Workshop'] ?? 0 }}"
                        data-competition-approved="{{ $approvedEventStats['Competition'] ?? 0 }}"
                        data-others-approved="{{ $approvedEventStats['Others'] ?? 0 }}"
                    ></canvas>
                </div>

                <div class="flex flex-col justify-center gap-3 text-sm text-slate-700 shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full" style="background-color:#1e3a8a"></span>
                        <span>Seminar</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full" style="background-color:#2563eb"></span>
                        <span>Webinar</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full" style="background-color:#3b82f6"></span>
                        <span>Workshop</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full" style="background-color:#8b5cf6"></span>
                        <span>Competition</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="w-3 h-3 rounded-full" style="background-color:#a78bfa"></span>
                        <span>Others</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
