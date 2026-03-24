<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PingEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_ping(): void
    {
        $response = $this->postJson('/api/ping', [
            'uuid' => '23bcd985-9aa8-4381-851d-141e063441cb',
            'battery_percent' => 87,
        ]);

        $response->assertStatus(201)
            ->assertJson(['status' => 'ok']);

        $this->assertDatabaseHas('pings', [
            'uuid' => '23bcd985-9aa8-4381-851d-141e063441cb',
            'battery_percent' => 87,
        ]);
    }

    public function test_validation_fails_without_uuid(): void
    {
        $response = $this->postJson('/api/ping', [
            'battery_percent' => 50,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('uuid');
    }

    public function test_validation_fails_without_battery_percent(): void
    {
        $response = $this->postJson('/api/ping', [
            'uuid' => 'device-001',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('battery_percent');
    }

    public function test_validation_fails_when_battery_percent_exceeds_100(): void
    {
        $response = $this->postJson('/api/ping', [
            'uuid' => 'device-001',
            'battery_percent' => 101,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('battery_percent');
    }

    public function test_validation_fails_when_battery_percent_is_negative(): void
    {
        $response = $this->postJson('/api/ping', [
            'uuid' => 'device-001',
            'battery_percent' => -1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('battery_percent');
    }

    public function test_validation_fails_when_uuid_exceeds_max_length(): void
    {
        $response = $this->postJson('/api/ping', [
            'uuid' => str_repeat('a', 256),
            'battery_percent' => 50,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('uuid');
    }
}
