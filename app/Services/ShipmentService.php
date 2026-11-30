<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShipmentService
{
    public function __construct(
        protected EtaService $etaService
    ) {}

    /**
     * Generate unique shipment number
     */
    public function generateShipmentNumber(): string
    {
        $year = date('Y');
        $random = strtoupper(substr(uniqid(), -5));
        $number = "JKC-{$year}-{$random}";

        while (Shipment::where('shipment_number', $number)->exists()) {
            $random = strtoupper(substr(uniqid(), -5));
            $number = "JKC-{$year}-{$random}";
        }

        return $number;
    }

    /**
     * Create shipment with items and initial tracking event
     */
    public function createShipment(array $data, ?User $creator = null): Shipment
    {
        return DB::transaction(function () use ($data, $creator) {
            $shipmentNumber = !empty($data['shipment_number'])
                ? $data['shipment_number']
                : $this->generateShipmentNumber();

            $expectedDeparture = Carbon::parse($data['expected_departure']);
            $expectedArrival = Carbon::parse($data['expected_arrival']);
            $estimatedArrival = !empty($data['estimated_arrival'])
                ? Carbon::parse($data['estimated_arrival'])
                : $expectedArrival->copy();

            // Evaluate initial delay
            $delayEval = $this->etaService->evaluateDelay($expectedArrival, $estimatedArrival);

            $shipment = Shipment::create([
                'shipment_number' => $shipmentNumber,
                'user_id' => $data['user_id'],
                'carrier_id' => $data['carrier_id'] ?? null,
                'origin_location_id' => $data['origin_location_id'],
                'destination_location_id' => $data['destination_location_id'],
                'current_location_id' => $data['origin_location_id'],
                'cargo_type' => $data['cargo_type'] ?? 'CONTAINER_FCL',
                'weight_kg' => $data['weight_kg'] ?? 0,
                'volume_cbm' => $data['volume_cbm'] ?? 0,
                'expected_departure' => $expectedDeparture,
                'expected_arrival' => $expectedArrival,
                'estimated_arrival' => $estimatedArrival,
                'current_status' => Shipment::STATUS_CREATED,
                'is_delayed' => $delayEval['is_delayed'],
                'delay_hours' => $delayEval['delay_hours'],
                'delay_severity' => $delayEval['delay_severity'],
                'delay_reason' => $delayEval['delay_reason'],
                'notes' => $data['notes'] ?? null,
            ]);

            // Add items if provided
            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    if (!empty($item['item_name'])) {
                        ShipmentItem::create([
                            'shipment_id' => $shipment->id,
                            'item_name' => $item['item_name'],
                            'quantity' => $item['quantity'] ?? 1,
                            'weight_kg' => $item['weight_kg'] ?? 0,
                            'volume_cbm' => $item['volume_cbm'] ?? 0,
                            'hs_code' => $item['hs_code'] ?? null,
                            'description' => $item['description'] ?? null,
                        ]);
                    }
                }
            }

            // Create initial tracking event
            $origin = $shipment->originLocation;
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => 'STATUS_CHANGE',
                'status' => Shipment::STATUS_CREATED,
                'location_name' => $origin ? "{$origin->name}, {$origin->city}" : 'Origin Facility',
                'latitude' => $origin?->latitude,
                'longitude' => $origin?->longitude,
                'event_time' => now(),
                'description' => 'Shipment booking created in JekCargo visibility system.',
                'created_by_user_id' => $creator?->id,
            ]);

            AuditService::log('SHIPMENT_CREATED', $shipment, null, $shipment->toArray(), $creator);

            return $shipment->load(['items', 'trackingEvents', 'originLocation', 'destinationLocation', 'carrier', 'user']);
        });
    }

    /**
     * Update shipment details and recalculate delay
     */
    public function updateShipment(Shipment $shipment, array $data, ?User $actor = null): Shipment
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $oldValues = $shipment->toArray();

            // If updating status, validate business rules
            if (isset($data['current_status']) && $data['current_status'] !== $shipment->current_status) {
                if (!$shipment->canTransitionTo($data['current_status'])) {
                    $newStat = $data['current_status'];
                    throw ValidationException::withMessages([
                        'current_status' => ["Cannot transition shipment from {$shipment->current_status} to {$newStat}."]
                    ]);
                }
            }

            $shipment->fill($data);

            if (isset($data['expected_arrival']) || isset($data['estimated_arrival'])) {
                $eval = $this->etaService->evaluateDelay($shipment->expected_arrival, $shipment->estimated_arrival);
                $shipment->is_delayed = $eval['is_delayed'];
                $shipment->delay_hours = $eval['delay_hours'];
                $shipment->delay_severity = $eval['delay_severity'];
                $shipment->delay_reason = $eval['delay_reason'];
            }

            $shipment->save();

            AuditService::log('SHIPMENT_UPDATED', $shipment, $oldValues, $shipment->fresh()->toArray(), $actor);

            return $shipment;
        });
    }

    /**
     * Delete shipment with terminal / lifecycle integrity checks
     */
    public function deleteShipment(Shipment $shipment, ?User $actor = null): bool
    {
        if (in_array($shipment->current_status, [Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_DELIVERED])) {
            throw ValidationException::withMessages([
                'shipment' => ["Cannot delete shipment in {$shipment->current_status} state. Cancel or archive instead."]
            ]);
        }

        $oldValues = $shipment->toArray();
        $deleted = $shipment->delete();

        if ($deleted) {
            AuditService::log('SHIPMENT_DELETED', $shipment, $oldValues, null, $actor);
        }

        return $deleted;
    }
}
