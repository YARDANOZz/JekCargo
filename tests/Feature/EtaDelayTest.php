<?php

namespace Tests\Feature;

use App\Models\Shipment;
use App\Services\EtaService;
use Carbon\Carbon;
use Tests\TestCase;

class EtaDelayTest extends TestCase
{
    public function test_eta_service_calculates_on_time_correctly(): void
    {
        $etaService = new EtaService();

        $base = Carbon::parse('2024-06-01 12:00:00');
        $expected = $base->copy()->addDays(5);
        $estimated = $base->copy()->addDays(5);

        $eval = $etaService->evaluateDelay($expected, $estimated);

        $this->assertFalse($eval['is_delayed']);
        $this->assertEquals(0.0, $eval['delay_hours']);
        $this->assertEquals(Shipment::SEVERITY_NONE, $eval['delay_severity']);
    }

    public function test_eta_service_calculates_low_severity_delay(): void
    {
        $etaService = new EtaService();

        $expected = Carbon::now();
        $estimated = Carbon::now()->addHours(4);

        $eval = $etaService->evaluateDelay($expected, $estimated);

        $this->assertTrue($eval['is_delayed']);
        $this->assertEquals(4.0, $eval['delay_hours']);
        $this->assertEquals(Shipment::SEVERITY_LOW, $eval['delay_severity']);
    }

    public function test_eta_service_calculates_medium_severity_delay(): void
    {
        $etaService = new EtaService();

        $expected = Carbon::now();
        $estimated = Carbon::now()->addHours(16);

        $eval = $etaService->evaluateDelay($expected, $estimated);

        $this->assertTrue($eval['is_delayed']);
        $this->assertEquals(16.0, $eval['delay_hours']);
        $this->assertEquals(Shipment::SEVERITY_MEDIUM, $eval['delay_severity']);
    }

    public function test_eta_service_calculates_high_severity_delay(): void
    {
        $etaService = new EtaService();

        $expected = Carbon::now();
        $estimated = Carbon::now()->addHours(36);

        $eval = $etaService->evaluateDelay($expected, $estimated);

        $this->assertTrue($eval['is_delayed']);
        $this->assertEquals(36.0, $eval['delay_hours']);
        $this->assertEquals(Shipment::SEVERITY_HIGH, $eval['delay_severity']);
    }
}
