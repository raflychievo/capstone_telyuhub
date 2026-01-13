@extends('layouts.admin')

@section('title', 'Admin | Events Requests')

@section('admin-content')
<div x-data="eventRequests()">
    <h1 class="text-2xl font-bold mb-6">Event Requests</h1>

    <div id="flash-message" class="hidden fixed top-4 left-1/2 -translate-x-1/2 bg-green-100 text-green-800 p-3 rounded z-50"></div>

    @if ($requests->isEmpty())
        <p class="text-gray-600">No event requests available.</p>
    @else
        <div class="max-h-[600px] overflow-y-auto overflow-x-auto bg-white shadow rounded-2xl p-4">
            <table class="w-full min-w-max border-collapse wrap-5">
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
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    @foreach ($requests as $req)
                        <tr id="event-{{ $req->id }}" class="hover:bg-slate-50 transition">
                            <td class="p-3 font-medium whitespace-normal break-words max-w-xs">{{ $req->event_name }}</td>
                            <td class="p-3">{{ $req->event_type }}</td>
                            <td class="p-3">
                                @if($req->is_onsite)
                                    {{ $req->location ?? '-' }}
                                @else
                                    <span class="text-blue-600 font-medium">Online</span>
                                @endif
                            </td>
                            <td class="p-3">
                                {{ optional($req->event_date)->format('d M Y') ?? '-' }}<br>
                                <span class="text-gray-500 text-xs">
                                    {{ optional($req->event_time)->format('H:i') ?? '-' }}
                                </span>
                            </td>
                            <td class="p-3">{{ $req->organizer_name ?? '-' }}</td>
                            <td class="p-3">{{ $req->organizer_contact_number ?? '-' }}</td>
                            <td class="p-3">{{ $req->user->name ?? 'Unknown' }}</td>
                            <td class="p-3">
                                @if($req->supporting_doc_1)
                                    <a href="{{ asset('storage/' . $req->supporting_doc_1) }}" target="_blank"
                                       class="text-blue-600 hover:underline">Doc 1</a>
                                @endif
                                @if($req->supporting_doc_2)
                                    <a href="{{ asset('storage/' . $req->supporting_doc_2) }}" target="_blank"
                                       class="ml-2 text-blue-600 hover:underline">Doc 2</a>
                                @endif
                            </td>
                            <td class="p-4 whitespace-nowrap">
                                @if ($req->status === 'approved')
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                                bg-green-100 text-green-700">
                                        Approved
                                    </span>
                                @elseif ($req->status === 'rejected')
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                                bg-red-100 text-red-700">
                                        Rejected
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-sm font-semibold
                                                bg-yellow-100 text-yellow-700">
                                        Pending
                                    </span>
                                @endif
                            </td>
                            <td class="p-3 text-center">
                                @if ($req->status === 'pending')
                                    <div class="flex gap-2 justify-center items-center" id="actions-{{ $req->id }}">
                                        <button @click="approve({{ $req->id }})"
                                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs">
                                            Approve
                                        </button>
                                        <button @click="openRejectModal({{ $req->id }})"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                                            Reject
                                        </button>
                                    </div>
                                @else
                                    <span class="text-gray-500 text-xs font-medium">No Actions</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Reject Modal -->
    <div x-show="rejectModalOpen" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
        <div @click.away="rejectModalOpen=false" class="bg-white rounded-lg p-6 w-96">
            <h2 class="text-lg font-bold mb-4">Reason for Rejection</h2>
            <input type="text" x-model="rejectionReason" placeholder="Enter reason"
                   class="w-full border px-3 py-2 rounded mb-4">
            <div class="flex justify-end gap-2">
                <button @click="rejectModalOpen=false"
                        class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400 text-gray-700">Cancel</button>
                <button @click="submitReject()"
                        class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white">Submit</button>
            </div>
        </div>
    </div>
</div>

<script>
function eventRequests() {
    return {
        rejectModalOpen: false,
        rejectionReason: '',
        currentEventId: null,

        openRejectModal(id) {
            this.currentEventId = id;
            this.rejectionReason = '';
            this.rejectModalOpen = true;
        },

        async approve(id) {
            try {
                const token = '{{ csrf_token() }}';
                const res = await fetch(`/admin/event-requests/${id}/approve`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token },
                });
                if(res.ok){
                    this.updateRowStatus(id, 'approved');
                    this.showFlash('Event approved successfully.', 'green');
                }
            } catch(err) {
                console.error(err);
            }
        },

        async submitReject() {
            if (!this.rejectionReason.trim()) return;
            try {
                const token = '{{ csrf_token() }}';
                const res = await fetch(`/admin/event-requests/${this.currentEventId}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ rejection_reason: this.rejectionReason })
                });
                if(res.ok){
                    this.updateRowStatus(this.currentEventId, 'rejected');
                    this.rejectModalOpen = false;
                    this.showFlash('Event rejected successfully.', 'red');
                }
            } catch(err){
                console.error(err);
            }
        },

        updateRowStatus(id, status){
            const row = document.querySelector(`#event-${id}`);
            const statusTd = row.querySelector('td:nth-child(10)');
            statusTd.textContent = status.charAt(0).toUpperCase() + status.slice(1);

            statusTd.className = status === 'approved'
                ? 'p-3 text-sm font-medium bg-green-200 text-green-800 rounded px-3 py-1'
                : status === 'rejected'
                    ? 'p-3 text-sm font-medium bg-red-200 text-red-800 rounded px-3 py-1'
                    : 'p-3 text-sm font-medium bg-yellow-200 text-yellow-800 rounded px-3 py-1';

            const actionTd = row.querySelector('td:last-child');
            actionTd.innerHTML = '<span class="text-gray-500 text-xs font-medium">No Actions</span>';
        },

        showFlash(message, color){
            const flash = document.getElementById('flash-message');
            flash.textContent = message;
            flash.classList.remove('hidden', 'bg-green-100','bg-red-100','text-green-800','text-red-800');

            if(color === 'green'){
                flash.classList.add('bg-green-100', 'text-green-800');
            } else {
                flash.classList.add('bg-red-100', 'text-red-800');
            }

            setTimeout(() => flash.classList.add('hidden'), 3000);
        }
    }
}
</script>

@endsection
