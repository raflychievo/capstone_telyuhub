<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function bookmarks()
    {
        $bookmarkedEvents = Auth::user()
            ->bookmarks()
            ->orderBy('event_time', 'asc')
            ->get()
            ->map(function ($event) {
                $event->is_bookmarked_by_user = true;
                return $event;
            });

        return view('users.bookmarks.index', compact('bookmarkedEvents'));
    }
}
