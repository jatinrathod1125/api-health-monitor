<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MonitorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company().' Website',
            'url' => fake()->url(),
            'method' => 'GET',
            'expected_status' => 200,
            'interval_minutes' => fake()->randomElement([1, 5, 10, 15, 30]),
            'is_active' => true,
            'current_status' => 'unknown',
        ];
    }
}
