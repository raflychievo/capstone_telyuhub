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
            'event_name'  => 'required|string|max:255',
            'event_type'  => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'event_time'  => 'required',
            'description' => 'nullable|string',
        ]);

        RequestEvent::create([
            'user_id'     => Auth::id(),
            'event_name'  => $validated['event_name'],
            'event_type'  => $validated['event_type'],
            'location'    => $validated['location'],
            'event_time'  => $validated['event_time'],
            'description' => $validated['description'] ?? null,
            'status'      => 'pending',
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

        return view('admin.requests.index', compact('requests'));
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
}
