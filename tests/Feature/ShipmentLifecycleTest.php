<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\TrackingService;
use Tests\TestCase;

class ShipmentLifecycleTest extends TestCase
{
    public function test_terminal_delivered_status_cannot_transition(): void
    {
        $delivered = Shipment::where('current_status', Shipment::STATUS_DELIVERED)->first();
        if (!$delivered) {
            $user = User::first();
            $origin = Location::first();
            $dest = Location::skip(1)->first();
            $delivered = Shipment::create([
                'shipment_number' => 'JKC-TEST-TERM',
                'user_id' => $user->id,
                'origin_location_id' => $origin->id,
                'destination_location_id' => $dest->id,
                'expected_departure' => now(),
                'expected_arrival' => now()->addDays(2),
                'estimated_arrival' => now()->addDays(2),
                'current_status' => Shipment::STATUS_DELIVERED,
            ]);
        }

        $this->assertTrue($delivered->isTerminal());
        $this->assertFalse($delivered->canTransitionTo(Shipment::STATUS_IN_TRANSIT));
        $this->assertFalse($delivered->canTransitionTo(Shipment::STATUS_CREATED));
    }

    public function test_created_shipment_can_transition_to_booked(): void
    {
        $shipment = Shipment::where('current_status', Shipment::STATUS_CREATED)->first();
        if (!$shipment) {
            $user = User::first();
            $origin = Location::first();
            $dest = Location::skip(1)->first();
            $shipment = Shipment::create([
                'shipment_number' => 'JKC-TEST-NEW',
                'user_id' => $user->id,
                'origin_location_id' => $origin->id,
                'destination_location_id' => $dest->id,
                'expected_departure' => now(),
                'expected_arrival' => now()->addDays(2),
                'estimated_arrival' => now()->addDays(2),
                'current_status' => Shipment::STATUS_CREATED,
            ]);
        }

        $this->assertTrue($shipment->canTransitionTo(Shipment::STATUS_BOOKED));
        $this->assertFalse($shipment->canTransitionTo(Shipment::STATUS_DELIVERED));
    }

    public function test_tracking_event_updates_shipment_status(): void
    {
        $operator = User::where('role', 'operator')->first();
        $user = User::first();
        $origin = Location::first();
        $dest = Location::skip(1)->first();

        Shipment::where('shipment_number', 'JKC-TEST-TRANS')->delete();

        $shipment = Shipment::create([
            'shipment_number' => 'JKC-TEST-TRANS',
            'user_id' => $user->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $dest->id,
            'expected_departure' => now(),
            'expected_arrival' => now()->addDays(3),
            'estimated_arrival' => now()->addDays(3),
            'current_status' => Shipment::STATUS_BOOKED,
        ]);

        $trackingService = app(TrackingService::class);

        $event = $trackingService->addEvent($shipment, [
            'event_type' => 'STATUS_CHANGE',
            'status' => Shipment::STATUS_PICKED_UP,
            'location_name' => 'Test Hub Logistics',
            'latitude' => -6.10,
            'longitude' => 106.88,
            'event_time' => now(),
            'description' => 'Container picked up for terminal transfer.',
        ], $operator);

        $this->assertEquals(Shipment::STATUS_PICKED_UP, $shipment->fresh()->current_status);
        $this->assertEquals('STATUS_CHANGE', $event->event_type);

        $shipment->delete();
    }
}
