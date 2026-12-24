<?php

namespace Database\Seeders;

use App\Models\Check;
use App\Models\Incident;
use App\Models\Monitor;
use Illuminate\Database\Seeder;

class MonitorSeeder extends Seeder
{
    public function run(): void
    {
        // real websites, so dashboard looks alive from day one
        $sites = [
            ['name' => 'Google', 'url' => 'https://www.google.com'],
            ['name' => 'GitHub', 'url' => 'https://github.com'],
            ['name' => 'Jatin OS Portfolio', 'url' => 'https://jatin-os-beige.vercel.app'],
            ['name' => 'Laravel Docs', 'url' => 'https://laravel.com/docs'],
            ['name' => 'Example (demo down)', 'url' => 'https://example.com/not-found-page', 'expected_status' => 200],
        ];

        foreach ($sites as $site) {
            $monitor = Monitor::create([
                'name' => $site['name'],
                'url' => $site['url'],
                'method' => 'GET',
                'expected_status' => $site['expected_status'] ?? 200,
                'interval_minutes' => 5,
                'is_active' => true,
            ]);

            // fake checks for last 24 hours, for chart + uptime
            $isDownSite = str_contains($site['url'], 'not-found');

            for ($i = 48; $i >= 0; $i--) {
                $isUp = $isDownSite ? false : fake()->boolean(96);

                Check::create([
                    'monitor_id' => $monitor->id,
                    'status_code' => $isUp ? 200 : ($isDownSite ? 404 : 503),
                    'response_time_ms' => fake()->numberBetween(90, 900),
                    'is_up' => $isUp,
                    'error_message' => $isUp ? null : 'Expected 200, got '.($isDownSite ? 404 : 503),
                    'checked_at' => now()->subMinutes($i * 30),
                ]);
            }

            $monitor->update([
                'current_status' => $isDownSite ? 'down' : 'up',
                'last_checked_at' => now(),
            ]);

            if ($isDownSite) {
                Incident::create([
                    'monitor_id' => $monitor->id,
                    'started_at' => now()->subHours(3),
                    'reason' => 'Expected 200, got 404',
                ]);
            }
        }
    }
}
