<?php

namespace Tests\Feature;

use App\Models\Monitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MonitorTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_loads(): void
    {
        Monitor::factory()->create();

        $this->get('/')->assertOk()->assertSee('Dashboard');
    }

    public function test_can_create_monitor(): void
    {
        // fake response so no real internet call happens
        Http::fake(['*' => Http::response('OK', 200)]);

        $this->post('/monitors', [
            'name' => 'My Site',
            'url' => 'https://example.com',
            'method' => 'GET',
            'expected_status' => 200,
            'interval_minutes' => 5,
            'is_active' => 1,
        ])->assertRedirect('/monitors');

        $this->assertDatabaseHas('monitors', ['name' => 'My Site', 'current_status' => 'up']);
        $this->assertDatabaseCount('checks', 1);
    }

    public function test_check_now_marks_site_down_on_wrong_status(): void
    {
        Http::fake(['*' => Http::response('Server Error', 500)]);

        $monitor = Monitor::factory()->create(['expected_status' => 200]);

        $this->postJson("/monitors/{$monitor->id}/check")
            ->assertOk()
            ->assertJson(['is_up' => false, 'status_code' => 500]);

        $this->assertDatabaseHas('monitors', ['id' => $monitor->id, 'current_status' => 'down']);
        // going down should also create an incident
        $this->assertDatabaseCount('incidents', 1);
    }

    public function test_check_now_recovers_and_closes_incident(): void
    {
        $monitor = Monitor::factory()->create(['current_status' => 'down']);
        $monitor->incidents()->create(['started_at' => now()->subHour(), 'reason' => 'down']);

        Http::fake(['*' => Http::response('OK', 200)]);

        $this->postJson("/monitors/{$monitor->id}/check")->assertJson(['is_up' => true]);

        $this->assertDatabaseHas('monitors', ['id' => $monitor->id, 'current_status' => 'up']);
        $this->assertNotNull($monitor->incidents()->first()->resolved_at);
    }

    public function test_validation_rejects_bad_url(): void
    {
        $this->post('/monitors', [
            'name' => 'Bad',
            'url' => 'not-a-url',
            'method' => 'GET',
            'expected_status' => 200,
            'interval_minutes' => 5,
        ])->assertSessionHasErrors('url');
    }

    public function test_can_delete_monitor_with_ajax(): void
    {
        $monitor = Monitor::factory()->create();

        $this->deleteJson("/monitors/{$monitor->id}")->assertOk();

        $this->assertDatabaseMissing('monitors', ['id' => $monitor->id]);
    }
}
