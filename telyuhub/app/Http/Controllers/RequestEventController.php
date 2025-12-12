<?php

namespace App\Http\Controllers;

use App\Models\RequestEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestEventController extends Controller
{
    /**
     * USER — view their own event requests.
     */
    public function index()
    {
        $requests = RequestEvent::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('users.events.index', compact('requests'));
    }

    /**
     * USER — show request creation form.
     */
    public function create()
    {
        return view('users.events.create');
    }

    /**
     * USER — store event request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_name'                => 'required|string|max:255',
            'event_type'                => 'required|string|max:255',
            'location'                  => 'required|string|max:255',
            'event_time'                => 'required|date',
            'organizer_name'            => 'required|string|max:255',
            'contact_number'            => 'nullable|string|max:20',
            'organizer_contact_number'  => 'required|string|max:20',
            'instagram'                 => 'nullable|string|max:255',
            'description'               => 'nullable|string',
            'is_onsite'                 => 'required|boolean',
        ]);

        RequestEvent::create([
            'user_id'                   => Auth::id(),
            'event_name'                => $validated['event_name'],
            'event_type'                => $validated['event_type'],
            'location'                  => $validated['location'],
            'event_time'                => $validated['event_time'],
            'organizer_name'            => $validated['organizer_name'],
            'contact_number'            => $validated['contact_number'] ?? null,
            'organizer_contact_number'  => $validated['organizer_contact_number'],
            'instagram'                 => $validated['instagram'] ?? null,
            'description'               => $validated['description'] ?? null,
            'status'                    => 'pending',
            'is_bookmark'               => false,
            'is_onsite'                 => $validated['is_onsite'],
        ]);

        return redirect()->route('users.events.index')
            ->with('success', 'Event request submitted successfully.');
    }

    /**
     * ADMIN — view all event requests.
     */
    public function indexAdmin()
    {
        $requests = RequestEvent::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.requests', compact('requests'));
    }

    /**
     * ADMIN — approve request.
     */
    public function approve($id)
    {
        $requestEvent = RequestEvent::findOrFail($id);
        $requestEvent->update(['status' => 'approved']);

        return back()->with('success', 'Event request approved.');
    }

    /**
     * ADMIN — reject request.
     */
    public function reject($id)
    {
        $requestEvent = RequestEvent::findOrFail($id);
        $requestEvent->update(['status' => 'rejected']);

        return back()->with('error', 'Event request rejected.');
    }

    /**
     * USER — show publish form for approved requests.
     */
    public function showPublishForm($id)
    {
        $event = RequestEvent::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->findOrFail($id);

        return view('users.events.post', compact('event'));
    }

    /**
     * USER — publish event with final poster + description.
     */
    public function publishEvent(Request $request, $id)
    {
        $event = RequestEvent::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->findOrFail($id);

        $validated = $request->validate([
            'poster' => 'nullable|image|max:2048',
            'final_description' => 'required|string',
        ]);

        if ($request->hasFile('poster')) {
            $fileName = time() . '.' . $request->poster->extension();
            $request->poster->storeAs('posters', $fileName, 'public'); // uses storage/app/public/posters
            $event->poster = $fileName;
        }

        $event->description = $validated['final_description'];
        $event->save();

        return redirect()->route('users.events.index')
            ->with('success', 'Your event has been published on the website!');
    }
}
