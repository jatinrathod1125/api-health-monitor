<?php

namespace App\Http\Controllers;

use App\Models\Check;
use App\Models\Incident;
use App\Models\Monitor;

class DashboardController extends Controller
{
    public function index()
    {
        $monitors = Monitor::with('latestCheck')->get();

        $stats = [
            'total' => $monitors->count(),
            'up' => $monitors->where('current_status', 'up')->count(),
            'down' => $monitors->where('current_status', 'down')->count(),
            // avg response time of last 24 hours, all monitors together
            'avg_response' => (int) round(Check::where('checked_at', '>=', now()->subDay())
                ->whereNotNull('response_time_ms')
                ->avg('response_time_ms') ?? 0),
        ];

        // overall uptime % last 24h
        $totalChecks = Check::where('checked_at', '>=', now()->subDay())->count();
        $upChecks = Check::where('checked_at', '>=', now()->subDay())->where('is_up', true)->count();
        $stats['uptime_24h'] = $totalChecks ? round(($upChecks / $totalChecks) * 100, 2) : null;

        $recentIncidents = Incident::with('monitor')->latest()->take(5)->get();
        $recentChecks = Check::with('monitor')->latest('checked_at')->take(8)->get();

        return view('dashboard', compact('monitors', 'stats', 'recentIncidents', 'recentChecks'));
    }
}
