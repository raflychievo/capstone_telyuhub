<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RequestEvent;
use App\Models\UserActionLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class EditRequestController extends Controller
{
    public function requestEditTable()
    {
        $requests = RequestEvent::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->orderBy('event_date', 'desc')
            ->orderBy('event_time', 'desc')
            ->get();

        return view('users.events.requestEdit', compact('requests'));
    }

    public function edit($id)
    {
        $requestEvent = RequestEvent::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('users.events.edit', compact('requestEvent'));
    }

    public function update(Request $request, $id)
    {
        $requestEvent = RequestEvent::where('user_id', Auth::id())->findOrFail($id);
        $isOnsite = $request->boolean('is_onsite');

        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'event_type' => 'required|string|max:255',
            'event_category' => 'required|in:campus,student_organization,ukm',
            'event_date' => 'required|date',
            'event_time' => 'required|date_format:H:i',
            'location' => $isOnsite ? 'required|string|max:255' : 'nullable|string|max:255',
            'organizer_name' => 'required|string|max:255',
            'organizer_contact_number' => 'nullable|string|max:20',
            'description' => 'required|string',
            'supporting_docs.*' => 'file|mimes:pdf,jpg,jpeg,png|max:2048',
            'poster' => 'nullable|image|max:2048',
        ]);

        $requestEvent->update([
            'edit_request_pending' => true,
            'pending_event_name' => $validated['event_name'],
            'pending_event_type' => $validated['event_type'],
            'pending_event_category' => $validated['event_category'],
            'pending_event_date' => Carbon::parse($validated['event_date'])->format('Y-m-d'),
            'pending_event_time' => Carbon::parse($validated['event_time'])->format('H:i:s'),
            'pending_is_onsite' => $isOnsite,
            'pending_location' => $isOnsite ? $validated['location'] : null,
            'pending_organizer_name' => $validated['organizer_name'],
            'pending_organizer_contact_number' => $validated['organizer_contact_number'] ?? null,
            'pending_description' => $validated['description'],
        ]);

        if ($request->hasFile('supporting_docs')) {
            $files = $request->file('supporting_docs');

            if (isset($files[0])) {
                if ($requestEvent->pending_supporting_doc_1) {
                    Storage::disk('public')->delete($requestEvent->pending_supporting_doc_1);
                }
                $requestEvent->pending_supporting_doc_1 = $files[0]->store('supporting_docs', 'public');
            }

            if (isset($files[1])) {
                if ($requestEvent->pending_supporting_doc_2) {
                    Storage::disk('public')->delete($requestEvent->pending_supporting_doc_2);
                }
                $requestEvent->pending_supporting_doc_2 = $files[1]->store('supporting_docs', 'public');
            }
        }

        if ($request->hasFile('poster')) {
            if ($requestEvent->pending_poster) {
                Storage::disk('public')->delete($requestEvent->pending_poster);
            }
            $requestEvent->pending_poster = $request->file('poster')->store('posters', 'public');
        }

        $requestEvent->save();

        UserActionLog::create([
            'user_id' => Auth::id(),
            'action' => 'submit_edit_request',
            'event_id' => $requestEvent->id,
        ]);

        return redirect()->route('users.events.requestEdit')
            ->with('success', 'Your edit request has been submitted successfully. It will be reviewed by the admin.');
    }

    public function editRequestsAdmin()
    {
        $requests = RequestEvent::with('user')
            ->where('edit_request_pending', true)
            ->orderBy('event_date', 'desc')
            ->orderBy('event_time', 'desc')
            ->get();

        return view('admin.editRequests', compact('requests'));
    }

    public function approveEdit($id)
    {
        $event = RequestEvent::findOrFail($id);

        $event->update([
            'event_name' => $event->pending_event_name,
            'event_type' => $event->pending_event_type,
            'event_category' => $event->pending_event_category,
            'event_date' => $event->pending_event_date,
            'event_time' => $event->pending_event_time,
            'is_onsite' => $event->pending_is_onsite,
            'location' => $event->pending_location,
            'organizer_name' => $event->pending_organizer_name,
            'organizer_contact_number' => $event->pending_organizer_contact_number,
            'description' => $event->pending_description,
            'supporting_doc_1' => $event->pending_supporting_doc_1 ?? $event->supporting_doc_1,
            'supporting_doc_2' => $event->pending_supporting_doc_2 ?? $event->supporting_doc_2,
            'poster' => $event->pending_poster ?? $event->poster,
            'edit_request_pending' => false,
            'pending_event_name' => null,
            'pending_event_type' => null,
            'pending_event_category' => null,
            'pending_event_date' => null,
            'pending_event_time' => null,
            'pending_is_onsite' => null,
            'pending_location' => null,
            'pending_organizer_name' => null,
            'pending_organizer_contact_number' => null,
            'pending_description' => null,
            'pending_supporting_doc_1' => null,
            'pending_supporting_doc_2' => null,
            'pending_poster' => null,
        ]);

        UserActionLog::create([
            'user_id' => Auth::id(),
            'action' => 'approve_edit_request',
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Edit request approved. Changes are now applied.');
    }

    public function rejectEdit(Request $request, $id)
    {
        $validated = $request->validate([
            'edit_rejection_reason' => 'required|string|max:500',
        ]);

        $event = RequestEvent::findOrFail($id);

        $event->update([
            'edit_request_pending' => false,
            'edit_rejection_reason' => $validated['edit_rejection_reason'],

            'pending_event_name' => null,
            'pending_event_type' => null,
            'pending_event_category' => null,
            'pending_event_date' => null,
            'pending_event_time' => null,
            'pending_is_onsite' => null,
            'pending_location' => null,
            'pending_organizer_name' => null,
            'pending_organizer_contact_number' => null,
            'pending_description' => null,
            'pending_supporting_doc_1' => null,
            'pending_supporting_doc_2' => null,
            'pending_poster' => null,
        ]);

        UserActionLog::create([
            'user_id' => Auth::id(),
            'action' => 'reject_edit_request',
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Edit request rejected successfully.');
    }

}
