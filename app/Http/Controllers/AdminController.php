<?php

namespace App\Http\Controllers;

use App\Models\RequestEvent;
use App\Models\User;
use App\Models\UserActionLog;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index()
    {
        $eventRequestStats = [
            'pending'  => RequestEvent::where('status', 'pending')->count(),
            'approved' => RequestEvent::where('status', 'approved')->count(),
            'rejected' => RequestEvent::where('status', 'rejected')->count(),
        ];

        $userStats = [
            'admin' => User::where('is_admin', true)->count(),
            'user'  => User::where('is_admin', false)->count(),
        ];

        $today = Carbon::today();

        $eventDateStats = [
            'all' => RequestEvent::where('status', 'approved')->count(),
            'past' => RequestEvent::where('status', 'approved')
                ->whereDate('event_date', '<', $today)
                ->count(),
            'next7' => RequestEvent::where('status', 'approved')
                ->whereBetween('event_date', [$today, $today->copy()->addDays(7)])
                ->count(),
            'next30' => RequestEvent::where('status', 'approved')
                ->whereBetween('event_date', [$today, $today->copy()->addDays(30)])
                ->count(),
        ];

        $monthlyEvents = RequestEvent::where('status', 'approved')
            ->selectRaw('MONTH(event_date) as month, COUNT(*) as count')
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $monthlyCounts = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyCounts[] = $monthlyEvents[$i] ?? 0;
        }

        // --- Normalize posted event types ---
        $rawPostedEvents = RequestEvent::where('status', 'approved')
            ->where('is_posted', true)
            ->pluck('event_type');

        $normalizedTypes = ['seminar', 'webinar', 'workshop', 'competition', 'others'];
        $postedEventTypes = array_fill_keys($normalizedTypes, 0);

        foreach ($rawPostedEvents as $type) {
            $typeNormalized = strtolower($type);
            if (!in_array($typeNormalized, ['seminar', 'webinar', 'workshop', 'competition'])) {
                $typeNormalized = 'others';
            }
            $postedEventTypes[$typeNormalized]++;
        }

        $postedEventStats = [
            'Seminar'    => $postedEventTypes['seminar'],
            'Webinar'    => $postedEventTypes['webinar'],
            'Workshop'   => $postedEventTypes['workshop'],
            'Competition'=> $postedEventTypes['competition'],
            'Others'     => $postedEventTypes['others'],
        ];

        // --- Normalize all approved event types for toggle chart ---
        $rawApprovedEvents = RequestEvent::where('status', 'approved')->pluck('event_type');
        $approvedEventTypes = array_fill_keys($normalizedTypes, 0);

        foreach ($rawApprovedEvents as $type) {
            $typeNormalized = strtolower($type);
            if (!in_array($typeNormalized, ['seminar', 'webinar', 'workshop', 'competition'])) {
                $typeNormalized = 'others';
            }
            $approvedEventTypes[$typeNormalized]++;
        }

        $approvedEventStats = [
            'Seminar'    => $approvedEventTypes['seminar'],
            'Webinar'    => $approvedEventTypes['webinar'],
            'Workshop'   => $approvedEventTypes['workshop'],
            'Competition'=> $approvedEventTypes['competition'],
            'Others'     => $approvedEventTypes['others'],
        ];

        $logs = $this->getUserLogs(50);

        return view('admin.dashboard', compact(
            'eventRequestStats',
            'userStats',
            'eventDateStats',
            'monthlyCounts',
            'postedEventStats',
            'approvedEventStats',
            'logs'
        ));
    }

    /**
     * Fetch latest user activity logs.
     */
    protected function getUserLogs(int $limit = 50)
    {
        return UserActionLog::with('user', 'event')
            ->latest()
            ->take($limit)
            ->get();
    }
}
