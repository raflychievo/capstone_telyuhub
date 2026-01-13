<?php

namespace App\Http\Controllers;

use App\Models\RequestEvent;
use App\Models\UserActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RequestEventController extends Controller
{
    /* ================= USER — LIST OWN REQUESTS ================= */
    public function index()
    {
        $requests = RequestEvent::where('user_id', Auth::id())
            ->orderBy('event_date', 'desc')
            ->orderBy('event_time', 'desc')
            ->get();

        return view('users.events.index', compact('requests'));
    }

    /* ================= USER — CREATE FORM ================= */
    public function create()
    {
        return view('users.events.create');
    }

    /* ================= USER — STORE REQUEST ================= */
    public function store(Request $request)
    {
        $isOnsite = $request->boolean('is_onsite');

        $validated = $request->validate([
            'event_name'       => 'required|string|max:255',
            'event_type'       => 'required|string|max:255',
            'event_category'   => 'required|in:campus,student_organization,ukm',
            'event_date'       => 'required|date',
            'event_time'       => 'required|date_format:H:i',
            'location'         => $isOnsite ? 'required|string|max:255' : 'nullable|string|max:255',
            'organizer_name'   => 'required|string|max:255',
            'organizer_contact_number' => 'nullable|string|max:20',
            'description'      => 'required|string',
            'supporting_docs'  => 'required|array|max:2',
            'supporting_docs.*'=> 'file|mimes:pdf,jpg,jpeg,png|max:2048',
            'is_onsite'        => 'required|boolean',
        ]);

        $doc1 = $doc2 = null;

        if ($request->hasFile('supporting_docs')) {
            $files = $request->file('supporting_docs');
            $doc1 = isset($files[0]) ? $files[0]->store('supporting_docs', 'public') : null;
            $doc2 = isset($files[1]) ? $files[1]->store('supporting_docs', 'public') : null;
        }

        $event = RequestEvent::create([
            'user_id'                  => Auth::id(),
            'event_name'               => $validated['event_name'],
            'event_type'               => $validated['event_type'],
            'event_category'           => $validated['event_category'],
            'event_date'               => $validated['event_date'],
            'event_time'               => $validated['event_time'],
            'location'                 => $isOnsite ? $validated['location'] : null,
            'is_onsite'                => $isOnsite,
            'organizer_name'           => $validated['organizer_name'],
            'organizer_contact_number' => $validated['organizer_contact_number'] ?? null,
            'description'              => $validated['description'],
            'supporting_doc_1'         => $doc1,
            'supporting_doc_2'         => $doc2,
            'status'                   => 'pending',
            'is_posted'                => false,
        ]);

        UserActionLog::create([
            'user_id'  => Auth::id(),
            'action'   => 'submit_event_request',
            'event_id' => $event->id,
        ]);

        return redirect()
            ->route('users.events.index')
            ->with('success', 'Event request submitted successfully.');
    }

    /* ================= ADMIN — VIEW REQUESTS ================= */
    public function indexAdmin()
    {
        $requests = RequestEvent::with('user')
            ->orderBy('event_date', 'desc')
            ->orderBy('event_time', 'desc')
            ->get();

        return view('admin.requests', compact('requests'));
    }

    /* ================= ADMIN — APPROVE EVENT ================= */
    public function approve($id)
    {
        $event = RequestEvent::findOrFail($id);

        $event->update([
            'status' => 'approved',
            'rejection_reason' => null,
        ]);

        UserActionLog::create([
            'user_id'  => Auth::id(),
            'action'   => 'approve_event_request',
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Event request approved.');
    }

    /* ================= ADMIN — REJECT EVENT ================= */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $event = RequestEvent::findOrFail($id);

        $event->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        UserActionLog::create([
            'user_id'  => Auth::id(),
            'action'   => 'reject_event_request',
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Event request rejected.');
    }

    /* ================= USER — PUBLISH EVENT ================= */
    public function showPublishForm($id)
    {
        $event = RequestEvent::where('user_id', Auth::id())->findOrFail($id);

        // Only approved events can be published
        if ($event->status !== 'approved') {
            return redirect()
                ->route('users.events.index')
                ->with('error', 'Only approved events can be published.');
        }

        return view('users.events.post', compact('event'));
    }

    public function publishEvent(Request $request, $id)
    {
        $event = RequestEvent::where('user_id', Auth::id())->findOrFail($id);

        if ($event->status !== 'approved') {
            return redirect()->route('users.events.index')
                ->with('error', 'Only approved events can be published.');
        }

        $validated = $request->validate([
            'poster' => 'required|image|max:2048',
            'final_description' => 'required|string',
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',
            'requires_registration' => 'nullable|boolean',
            'registration_link' => 'nullable|url|max:255',
            'social_media_link' => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('poster')) {
            if ($event->poster) {
                Storage::disk('public')->delete('posters/' . $event->poster);
            }

            $filename = time().'_'.uniqid().'.'.$request->poster->extension();
            $request->poster->storeAs('posters', $filename, 'public');
            $event->poster = $filename;
        }

        $event->update([
            'description' => $validated['final_description'],
            'contact_person' => $validated['contact_person'],
            'contact_number' => $validated['contact_number'],
            'requires_registration' => $validated['requires_registration'] ?? false,
            'registration_link' => $validated['registration_link'],
            'social_media_link' => $validated['social_media_link'],
            'is_posted' => true,
        ]);

        UserActionLog::create([
            'user_id'  => Auth::id(),
            'action'   => 'publish_event',
            'event_id' => $event->id,
        ]);

        return redirect()->route('users.events.index')
            ->with('success', 'Your event has been published.');
    }

    /* ================= ADMIN — DELETE EVENT ================= */
    public function deleteEvent($id)
    {
        $event = RequestEvent::findOrFail($id);

        foreach (['poster', 'supporting_doc_1', 'supporting_doc_2'] as $file) {
            if ($event->$file) {
                Storage::disk('public')->delete($event->$file);
            }
        }

        UserActionLog::create([
            'user_id'  => Auth::id(),
            'action'   => 'delete_event',
            'event_id' => $event->id,
        ]);

        $event->delete();

        return back()->with('success', 'Event deleted successfully.');
    }

    /* ================= ADMIN — MANAGE POSTED EVENTS ================= */
    public function managePostedEvents()
    {
        $events = RequestEvent::with('user')
            ->where('is_posted', true)
            ->orderBy('event_date', 'desc')
            ->orderBy('event_time', 'desc')
            ->get();

        return view('admin.events', compact('events'));
    }
}
