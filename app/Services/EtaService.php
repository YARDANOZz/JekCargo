<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\SystemSetting;
use Carbon\Carbon;

class EtaService
{
    /**
     * Calculate delay and severity based on deterministic rules
     */
    public function evaluateDelay(Carbon|string $expectedArrival, Carbon|string $estimatedArrival): array
    {
        $expected = Carbon::parse($expectedArrival);
        $estimated = Carbon::parse($estimatedArrival);

        $diffMinutes = $estimated->gt($expected) ? $expected->diffInMinutes($estimated) : 0;
        $diffHours = round($diffMinutes / 60, 2);

        if ($diffHours > 0) {
            $threshold = (float) SystemSetting::get('delay_threshold_hours', 12);

            $severity = Shipment::SEVERITY_LOW;
            if ($diffHours > 24) {
                $severity = Shipment::SEVERITY_HIGH;
            } elseif ($diffHours > 6) {
                $severity = Shipment::SEVERITY_MEDIUM;
            }

            return [
                'is_delayed' => true,
                'delay_hours' => $diffHours,
                'delay_severity' => $severity,
                'exceeds_threshold' => $diffHours >= $threshold,
                'threshold' => $threshold,
                'delay_reason' => "Estimated arrival exceeds expected schedule by {$diffHours} hours (Severity: {$severity})",
            ];
        }

        return [
            'is_delayed' => false,
            'delay_hours' => 0.0,
            'delay_severity' => Shipment::SEVERITY_NONE,
            'exceeds_threshold' => false,
            'threshold' => (float) SystemSetting::get('delay_threshold_hours', 12),
            'delay_reason' => null,
        ];
    }

    /**
     * Recalculate and update shipment delay metrics
     */
    public function updateShipmentDelay(Shipment $shipment): Shipment
    {
        $eval = $this->evaluateDelay($shipment->expected_arrival, $shipment->estimated_arrival);

        $shipment->update([
            'is_delayed' => $eval['is_delayed'],
            'delay_hours' => $eval['delay_hours'],
            'delay_severity' => $eval['delay_severity'],
            'delay_reason' => $eval['delay_reason'],
        ]);

        return $shipment;
    }

    /**
     * Compute operational metrics
     */
    public function getPerformanceMetrics(): array
    {
        $total = Shipment::count();
        if ($total === 0) {
            return [
                'on_time_rate' => 100.0,
                'avg_delay_hours' => 0.0,
                'delayed_count' => 0,
            ];
        }

        $delayed = Shipment::where('is_delayed', true)->count();
        $delivered = Shipment::where('current_status', Shipment::STATUS_DELIVERED)->count();
        $deliveredOnTime = Shipment::where('current_status', Shipment::STATUS_DELIVERED)
            ->where('is_delayed', false)
            ->count();

        $onTimeRate = $delivered > 0
            ? round(($deliveredOnTime / $delivered) * 100, 1)
            : round((($total - $delayed) / $total) * 100, 1);

        $avgDelay = Shipment::where('is_delayed', true)->avg('delay_hours') ?? 0.0;

        return [
            'on_time_rate' => (float) $onTimeRate,
            'avg_delay_hours' => round((float) $avgDelay, 1),
            'delayed_count' => $delayed,
        ];
    }
}
