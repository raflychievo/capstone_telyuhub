<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\RequestEvent;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MainController extends Controller
{
    /* ================= USER MAIN PAGE ================= */
    public function userMain(Request $request)
    {
        $today  = Carbon::today();
        $userId = Auth::id();

        $query  = $request->input('q');
        $filter = $request->input('filter');

        /*
        |--------------------------------------------------------------------------
        | BASE QUERY (reused)
        |--------------------------------------------------------------------------
        */
        $baseQuery = RequestEvent::public()
            ->whereNotNull('poster')
            ->when($query, function ($q) use ($query) {
                $q->where(function ($qq) use ($query) {
                    $qq->where('event_name', 'like', "%{$query}%")
                    ->orWhere('event_type', 'like', "%{$query}%")
                    ->orWhere('location', 'like', "%{$query}%");
                });
            })
            ->when($filter, function ($q) use ($filter, $today) {
                match ($filter) {
                    'past' => $q->where('event_date', '<', $today),
                    '7'    => $q->whereBetween('event_date', [$today, $today->copy()->addDays(7)]),
                    '30'   => $q->whereBetween('event_date', [$today, $today->copy()->addDays(30)]),
                    default => null,
                };
            });

        /*
        |--------------------------------------------------------------------------
        | UPCOMING EVENTS
        |--------------------------------------------------------------------------
        */
        $upcomingEvents = (clone $baseQuery)
            ->whereDate('event_date', '>=', $today)
            ->orderBy('event_date')
            ->limit(4)
            ->withExists([
                'bookmarkedBy as is_bookmarked_by_user' => fn ($q) =>
                    $q->where('user_id', $userId)
            ])
            ->get()
            ->map(fn ($e) => tap($e, fn ($event) =>
                $event->days_until = $today->diffInDays(
                    Carbon::parse($event->event_date),
                    false
                )
            ));

        /*
        |--------------------------------------------------------------------------
        | PAST EVENTS
        |--------------------------------------------------------------------------
        */
        $pastEvents = (clone $baseQuery)
            ->whereDate('event_date', '<', $today)
            ->orderBy('event_date', 'desc')
            ->limit(4)
            ->withExists([
                'bookmarkedBy as is_bookmarked_by_user' => fn ($q) =>
                    $q->where('user_id', $userId)
            ])
            ->get();

        $studentOrgEvents = (clone $baseQuery)
            ->where('event_category', 'student_organization')
            ->whereDate('event_date', '>=', $today)
            ->orderBy('event_date')
            ->limit(4)
            ->withExists([
                'bookmarkedBy as is_bookmarked_by_user' => fn ($q) =>
                    $q->where('user_id', $userId)
            ])
            ->get()
            ->map(fn ($e) => tap($e, fn ($event) =>
                $event->days_until = $today->diffInDays(
                    Carbon::parse($event->event_date),
                    false
                )
            ));

        return view('users.main', compact(
            'upcomingEvents',
            'pastEvents',
            'studentOrgEvents',
            'query',
            'filter'
        ));
    }

    /* ================= EVENT DETAIL ================= */
    public function show($id)
    {
        $event = RequestEvent::public()
            ->withExists([
                'bookmarkedBy as is_bookmarked_by_user' => fn ($q) =>
                    $q->where('user_id', Auth::id())
            ])
            ->findOrFail($id);

        return view('users.events.show', compact('event'));
    }

    /* ================= TOGGLE BOOKMARK ================= */
    public function toggleBookmark(Request $request, $id)
    {
        $event = RequestEvent::public()->findOrFail($id);

        $request->user()->bookmarks()->toggle($event->id);

        return response()->json([
            'is_bookmarked' => $request->user()
                ->bookmarks()
                ->where('event_id', $event->id)
                ->exists()
        ]);
    }

    /* ================= SEARCH EVENTS ================= */
    public function search(Request $request)
    {
        $query = $request->input('q');

        $events = RequestEvent::public()
            ->where(function ($q) use ($query) {
                $q->where('event_name', 'LIKE', "%{$query}%")
                  ->orWhere('event_type', 'LIKE', "%{$query}%")
                  ->orWhere('location', 'LIKE', "%{$query}%");
            })
            ->orderBy('event_date')
            ->withExists([
                'bookmarkedBy as is_bookmarked_by_user' => fn ($q) =>
                    $q->where('user_id', Auth::id())
            ])
            ->get();

        return view('users.events.index', compact('events', 'query'));
    }

    /* ================= EVENT CATALOG ================= */
    public function catalog(Request $request)
    {
        $query  = $request->input('q');
        $filter = $request->input('filter');
        $today  = Carbon::today();
        $userId = Auth::id();

        $events = RequestEvent::public()
            ->when($query, function ($q) use ($query) {
                $q->where(function ($qq) use ($query) {
                    $qq->where('event_name', 'like', "%{$query}%")
                       ->orWhere('event_type', 'like', "%{$query}%")
                       ->orWhere('location', 'like', "%{$query}%");
                });
            })
            ->when($filter, function ($q) use ($filter, $today) {
                match ($filter) {
                    'past' => $q->where('event_date', '<', $today),
                    '7'    => $q->whereBetween('event_date', [$today, $today->copy()->addDays(7)]),
                    '30'   => $q->whereBetween('event_date', [$today, $today->copy()->addDays(30)]),
                    default => null,
                };
            })
            ->orderBy('event_date')
            ->withExists([
                'bookmarkedBy as is_bookmarked_by_user' => fn ($q) =>
                    $q->where('user_id', $userId)
            ])
            ->paginate(10)
            ->withQueryString();

        return view('users.events.catalog', compact('events', 'query', 'filter'));
    }

    /* ================= BOOKMARKS ================= */
    public function bookmarks(Request $request)
    {
        $user   = Auth::user();
        $today  = now()->startOfDay();
        $filter = $request->query('filter', 'all');

        // Fetch bookmarked events with optional filter
        $bookmarkedEvents = $user->bookmarks()
            ->where('status', 'approved')
            ->where('is_posted', 1)
            ->when($filter !== 'all', function ($query) use ($filter, $today) {
                if (in_array($filter, ['7', '30'])) {
                    $query->whereBetween('event_date', [
                        $today,
                        $today->copy()->addDays((int) $filter)
                    ]);
                }
            })
            ->orderBy('event_date', 'asc')
            ->get()
            ->map(fn ($event) => tap($event, fn ($e) => $e->is_bookmarked_by_user = true));

        $upcomingEvents = $bookmarkedEvents->filter(fn($e) =>
            Carbon::parse($e->event_date)->isToday() ||
            Carbon::parse($e->event_date)->isFuture()
        );

        $pastEvents = $bookmarkedEvents->filter(fn($e) =>
            Carbon::parse($e->event_date)->isPast() &&
            !Carbon::parse($e->event_date)->isToday()
        );

        return view('users.bookmarks.index', compact(
            'upcomingEvents',
            'pastEvents',
            'filter'
        ));
    }

}
