<?php

namespace App\Services;

use App\Models\Check;
use App\Models\Incident;
use App\Models\Monitor;
use Illuminate\Support\Facades\Http;

class MonitorChecker
{
    /**
     * Ping one monitor URL and save the result.
     * Returns the Check record so controller can show it on screen.
     */
    public function check(Monitor $monitor): Check
    {
        $start = microtime(true);
        $statusCode = null;
        $error = null;

        try {
            // timeout 10 sec, otherwise a dead site will hang our page
            $response = Http::timeout(10)->send($monitor->method, $monitor->url);
            $statusCode = $response->status();
        } catch (\Exception $e) {
            // DNS fail, timeout, connection refused... all come here
            $error = $e->getMessage();
        }

        $responseTime = (int) round((microtime(true) - $start) * 1000);

        // up only if status code matches what user expected
        $isUp = $statusCode !== null && $statusCode === $monitor->expected_status;

        if (! $isUp && ! $error) {
            $error = "Expected {$monitor->expected_status}, got {$statusCode}";
        }

        $check = Check::create([
            'monitor_id' => $monitor->id,
            'status_code' => $statusCode,
            'response_time_ms' => $statusCode ? $responseTime : null,
            'is_up' => $isUp,
            'error_message' => $isUp ? null : $error,
            'checked_at' => now(),
        ]);

        $this->updateStatusAndIncident($monitor, $isUp, $error);

        return $check;
    }

    // open / close incident when status changes
    private function updateStatusAndIncident(Monitor $monitor, bool $isUp, ?string $error): void
    {
        $oldStatus = $monitor->current_status;
        $newStatus = $isUp ? 'up' : 'down';

        if ($newStatus === 'down' && $oldStatus !== 'down') {
            Incident::create([
                'monitor_id' => $monitor->id,
                'started_at' => now(),
                'reason' => $error,
            ]);
        }

        if ($newStatus === 'up' && $oldStatus === 'down') {
            // close the open incident
            $monitor->incidents()
                ->whereNull('resolved_at')
                ->latest()
                ->first()
                ?->update(['resolved_at' => now()]);
        }

        $monitor->update([
            'current_status' => $newStatus,
            'last_checked_at' => now(),
        ]);
    }
}
