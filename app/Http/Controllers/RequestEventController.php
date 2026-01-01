<?php

namespace App\Http\Controllers;

use App\Models\RequestEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class RequestEventController extends Controller
{
    /**
     * USER — view their own event requests.
     */
    public function index()
    {
        $requests = RequestEvent::where('user_id', Auth::id())
            ->orderBy('event_date', 'desc')
            ->orderBy('event_time', 'desc')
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
        $isOnsite = $request->boolean('is_onsite');

        $validated = $request->validate([
            'event_name'               => 'required|string|max:255',
            'event_type'               => 'required|string|max:255',
            'location'                 => $isOnsite ? 'required|string|max:255' : 'nullable|string|max:255',

            // ✅ NEW
            'event_date'               => 'required|date',
            'event_time'               => 'required|date_format:H:i',

            'organizer_name'           => 'required|string|max:255',
            'organizer_contact_number' => 'nullable|string|max:20',
            'contact_person'           => 'nullable|string|max:255',
            'contact_number'           => 'nullable|string|max:20',
            'social_media_link'        => 'nullable|url|max:255',
            'description'              => 'nullable|string',

            'is_onsite'                => 'required|boolean',
            'requires_registration'    => 'sometimes|boolean',
            'registration_link'        => 'nullable|url|max:255',
        ]);

        RequestEvent::create([
            'user_id'                  => Auth::id(),
            'event_name'               => $validated['event_name'],
            'event_type'               => $validated['event_type'],
            'location'                 => $isOnsite ? $validated['location'] : null,
            'event_date'               => $validated['event_date'],
            'event_time'               => $validated['event_time'],
            'organizer_name'           => $validated['organizer_name'],
            'organizer_contact_number' => $validated['organizer_contact_number'] ?? null,
            'contact_person'           => $validated['contact_person'] ?? null,
            'contact_number'           => $validated['contact_number'] ?? null,
            'social_media_link'        => $validated['social_media_link'] ?? null,
            'description'              => $validated['description'] ?? null,
            'status'                   => 'pending',
            'is_onsite'                => $isOnsite,
            'requires_registration'    => $request->has('requires_registration'),
            'registration_link'        => $validated['registration_link'] ?? null,
            'is_posted'                => false,
            'poster'                   => null,
        ]);

        return redirect()
            ->route('users.events.index')
            ->with('success', 'Event request submitted successfully.');
    }

    /**
     * ADMIN — view all event requests.
     */
    public function indexAdmin()
    {
        $requests = RequestEvent::with('user')
            ->orderBy('event_date', 'desc')
            ->orderBy('event_time', 'desc')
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
     * USER — publish event.
     */
    public function publishEvent(Request $request, $id)
    {
        $event = RequestEvent::where('user_id', Auth::id())->findOrFail($id);

        if ($event->status !== 'approved') {
            return redirect()
                ->route('users.events.index')
                ->with('error', 'You can only publish approved events.');
        }

        $isOnsite = $request->boolean('is_onsite');

        $validated = $request->validate([
            'poster'                => 'required|image|max:2048',
            'final_description'     => 'required|string',
            'contact_person'        => 'nullable|string|max:255',
            'contact_number'        => 'nullable|string|max:20',
            'social_media_link'     => 'nullable|url|max:255',
            'requires_registration' => 'sometimes|boolean',
            'registration_link'     => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('posters', $fileName, 'public');
            $event->poster = $fileName;
        }

        $event->description           = $validated['final_description'];
        $event->contact_person        = $validated['contact_person'] ?? null;
        $event->contact_number        = $validated['contact_number'] ?? null;
        $event->social_media_link     = $validated['social_media_link'] ?? null;
        $event->requires_registration = $request->has('requires_registration');
        $event->registration_link     = $validated['registration_link'] ?? null;
        $event->is_posted             = true;
        $event->is_onsite             = $isOnsite;

        if (!$isOnsite) {
            $event->location = null;
        }

        $event->save();

        return redirect()
            ->route('users.events.index')
            ->with('success', 'Your event has been published on the website!');
    }

    /**
     * ADMIN — view all posted events.
     */
    public function managePostedEvents()
    {
        $events = RequestEvent::with('user')
            ->orderBy('event_date', 'desc')
            ->orderBy('event_time', 'desc')
            ->get();

        return view('admin.events', compact('events'));
    }

    /**
     * ADMIN — delete any event.
     */
    public function deleteEvent($id)
    {
        $event = RequestEvent::findOrFail($id);

        if ($event->poster && Storage::disk('public')->exists('posters/' . $event->poster)) {
            Storage::disk('public')->delete('posters/' . $event->poster);
        }

        $event->delete();

        return back()->with('success', 'Event deleted successfully.');
    }
}
