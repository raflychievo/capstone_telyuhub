<?php

namespace App\Http\Controllers;

use App\Models\RequestEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EventController extends Controller
{
    public function userMain()
    {
        $userId = Auth::id();
        $now = Carbon::now();

        $query = RequestEvent::query()
            ->where('is_posted', true)
            ->whereNotNull('poster')
            ->orderBy('event_time', 'asc');

        if ($userId) {
            $query->withExists([
                'bookmarkedBy as is_bookmarked_by_user' => fn ($q) =>
                    $q->where('user_id', $userId)
            ]);
        }

        $events = $query->get();

        // Split events
        $upcomingEvents = $events->filter(fn ($event) =>
            Carbon::parse($event->event_time)->greaterThanOrEqualTo($now)
        );

        $pastEvents = $events->filter(fn ($event) =>
            Carbon::parse($event->event_time)->lessThan($now)
        );

        return view('users.main', compact(
            'upcomingEvents',
            'pastEvents'
        ));
    }

    public function show($id)
    {
        $event = RequestEvent::withExists([
            'bookmarkedBy as is_bookmarked_by_user' => fn ($q) =>
                $q->where('user_id', Auth::id())
        ])->findOrFail($id);

        return view('users.events.show', compact('event'));
    }

    public function toggleBookmark(Request $request, $id)
    {
        $event = RequestEvent::findOrFail($id);
        $user = $request->user();

        $user->bookmarks()->toggle($event->id);

        return response()->json([
            'is_bookmarked' => $user
                ->bookmarks()
                ->where('event_id', $event->id)
                ->exists()
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $events = RequestEvent::query()
            ->where('is_posted', true)
            ->where(function ($q) use ($query) {
                $q->where('event_name', 'like', "%{$query}%")
                ->orWhere('event_type', 'like', "%{$query}%")
                ->orWhere('location', 'like', "%{$query}%");
            })
            ->orderBy('event_time', 'asc')
            ->get();

        return view('users.events.index', compact('events', 'query'));
    }

    public function catalog(Request $request)
    {
        $query = $request->input('q');
        $filter = $request->input('filter');

        $events = RequestEvent::query()
            ->where('is_posted', true)
            ->when($query, function ($q) use ($query) {
                $q->where('event_name', 'like', "%{$query}%")
                  ->orWhere('event_type', 'like', "%{$query}%")
                  ->orWhere('location', 'like', "%{$query}%");
            })
            ->orderBy('event_time', 'asc')
            ->withExists([
                'bookmarkedBy as is_bookmarked_by_user' => function ($q) {
                    $q->where('user_id', Auth::id());
                }
            ])
            ->get();

        return view('users.events.catalog', compact('events', 'query', 'filter'));
    }
}
