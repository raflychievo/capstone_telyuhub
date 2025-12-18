<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RequestEvent;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function userMain()
    {
        $userId = Auth::id();

        $upcomingEvents = RequestEvent::where('is_posted', true)
            ->whereNotNull('poster')
            ->orderBy('event_time', 'asc')
            ->get()
            ->map(function ($event) use ($userId) {
                $event->is_bookmarked_by_user = $userId
                    ? $event->bookmarkedBy()->where('user_id', $userId)->exists()
                    : false;
                return $event;
            });

        return view('users.main', compact('upcomingEvents'));
    }

    public function show($id)
    {
        $event = RequestEvent::findOrFail($id);

        $event->is_bookmarked_by_user = Auth::check()
            ? $event->bookmarkedBy()->where('user_id', Auth::id())->exists()
            : false;

        return view('users.events.show', compact('event'));
    }

    public function toggleBookmark(Request $request, $id)
    {
        $event = RequestEvent::findOrFail($id);
        $user = $request->user();

        $user->bookmarks()->toggle($event->id);

        return response()->json([
            'is_bookmarked' => $user->bookmarks()->where('event_id', $event->id)->exists()
        ]);
    }
}
