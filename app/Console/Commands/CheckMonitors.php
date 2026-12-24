<?php

namespace App\Console\Commands;

use App\Models\Monitor;
use App\Services\MonitorChecker;
use Illuminate\Console\Command;

class CheckMonitors extends Command
{
    protected $signature = 'monitors:check';

    protected $description = 'Check all active monitors whose interval time is due';

    public function handle(MonitorChecker $checker): int
    {
        $monitors = Monitor::where('is_active', true)->get();
        $checked = 0;

        foreach ($monitors as $monitor) {
            // skip if last check was recent (interval not completed yet)
            if ($monitor->last_checked_at
                && $monitor->last_checked_at->addMinutes($monitor->interval_minutes)->isFuture()) {
                continue;
            }

            $check = $checker->check($monitor);
            $checked++;

            $this->info($monitor->name.': '.($check->is_up ? 'UP' : 'DOWN')
                .' ('.($check->status_code ?? 'no response').', '
                .($check->response_time_ms ?? '-').' ms)');
        }

        $this->info("Done. Checked {$checked} monitor(s).");

        return self::SUCCESS;
    }
}
