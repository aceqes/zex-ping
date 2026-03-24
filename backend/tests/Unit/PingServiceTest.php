<?php

namespace Tests\Unit;

use App\Models\Ping;
use App\Services\PingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PingServiceTest extends TestCase
{
    use RefreshDatabase;

    private PingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PingService();
    }

    public function test_store_creates_ping_in_database(): void
    {
        $this->service->store([
            'uuid' => 'device-001',
            'battery_percent' => 85,
        ]);

        $this->assertDatabaseHas('pings', [
            'uuid' => 'device-001',
            'battery_percent' => 85,
        ]);
    }

    public function test_store_returns_ping_model(): void
    {
        $ping = $this->service->store([
            'uuid' => 'device-002',
            'battery_percent' => 42,
        ]);

        $this->assertInstanceOf(Ping::class, $ping);
        $this->assertEquals('device-002', $ping->uuid);
        $this->assertEquals(42, $ping->battery_percent);
    }
}
