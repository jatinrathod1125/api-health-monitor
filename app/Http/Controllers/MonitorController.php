<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMonitorRequest;
use App\Http\Requests\UpdateMonitorRequest;
use App\Models\Monitor;
use App\Services\MonitorChecker;
use Illuminate\Http\Request;

class MonitorController extends Controller
{
    public function index(Request $request)
    {
        $monitors = Monitor::with('latestCheck')
            ->search($request->search)
            ->when($request->status, fn ($q) => $q->where('current_status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // for AJAX search/filter return only the table part
        if ($request->ajax()) {
            return view('monitors._table', compact('monitors'));
        }

        return view('monitors.index', compact('monitors'));
    }

    public function create()
    {
        return view('monitors.create');
    }

    public function store(StoreMonitorRequest $request, MonitorChecker $checker)
    {
        $monitor = Monitor::create($request->validated());

        // first check right away, so status is not "unknown"
        $checker->check($monitor);

        return redirect()->route('monitors.index')
            ->with('success', 'Monitor added and first check done.');
    }

    public function show(Monitor $monitor)
    {
        $checks = $monitor->checks()->paginate(15);

        // last 30 checks for chart, old to new order
        $chartChecks = $monitor->checks()->take(30)->get()->reverse()->values();

        return view('monitors.show', compact('monitor', 'checks', 'chartChecks'));
    }

    public function edit(Monitor $monitor)
    {
        return view('monitors.edit', compact('monitor'));
    }

    public function update(UpdateMonitorRequest $request, Monitor $monitor)
    {
        $monitor->update($request->validated());

        return redirect()->route('monitors.index')
            ->with('success', 'Monitor updated successfully.');
    }

    public function destroy(Request $request, Monitor $monitor)
    {
        $monitor->delete(); // checks + incidents are cascade deleted

        if ($request->ajax()) {
            return response()->json(['message' => 'Monitor deleted.']);
        }

        return redirect()->route('monitors.index')
            ->with('success', 'Monitor deleted.');
    }

    // "Check now" button - called via jQuery AJAX
    public function checkNow(Monitor $monitor, MonitorChecker $checker)
    {
        $check = $checker->check($monitor);

        return response()->json([
            'status' => $monitor->fresh()->current_status,
            'status_code' => $check->status_code,
            'response_time_ms' => $check->response_time_ms,
            'is_up' => $check->is_up,
            'error' => $check->error_message,
            'checked_at' => $check->checked_at->format('d M, h:i A'),
            'uptime_24h' => $monitor->uptime(24),
        ]);
    }
}
