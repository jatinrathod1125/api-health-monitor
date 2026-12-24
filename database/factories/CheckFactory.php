<?php

namespace Database\Factories;

use App\Models\Monitor;
use Illuminate\Database\Eloquent\Factories\Factory;

class CheckFactory extends Factory
{
    public function definition(): array
    {
        $isUp = fake()->boolean(90); // mostly up, sometimes down

        return [
            'monitor_id' => Monitor::factory(),
            'status_code' => $isUp ? 200 : fake()->randomElement([500, 502, 503, 404]),
            'response_time_ms' => fake()->numberBetween(80, 1200),
            'is_up' => $isUp,
            'error_message' => $isUp ? null : 'Server error',
            'checked_at' => now()->subMinutes(fake()->numberBetween(0, 60 * 24)),
        ];
    }
}
