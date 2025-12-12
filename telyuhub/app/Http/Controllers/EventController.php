<?php

    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use App\Models\RequestEvent;

    class EventController extends Controller
    {
        public function userMain()
        {
            $upcomingEvents = RequestEvent::where('is_posted', true)
                ->whereNotNull('poster')
                ->orderBy('event_time', 'asc')
                ->get()
                ->map(function ($event) {
                    $event->poster = basename($event->poster);
                    return $event;
                });

            return view('users.main', compact('upcomingEvents'));
        }

        public function show($id)
        {
            $event = RequestEvent::findOrFail($id);
            return view('events.show', compact('event'));
        }
    }
