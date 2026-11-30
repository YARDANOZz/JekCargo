<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TrackingService
{
    public function __construct(
        protected EtaService $etaService
    ) {}

    /**
     * Add tracking event with chronological validation and shipment update
     */
    public function addEvent(Shipment $shipment, array $data, ?User $actor = null): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $eventTime = Carbon::parse($data['event_time'] ?? now());
            $newStatus = $data['status'] ?? $shipment->current_status;

            // Business rule: status transition check if status is changing
            if ($newStatus !== $shipment->current_status) {
                if (!$shipment->canTransitionTo($newStatus)) {
                    throw ValidationException::withMessages([
                        'status' => ["Cannot transition shipment from '{$shipment->current_status}' to '{$newStatus}'."]
                    ]);
                }
            }

            // Create tracking event
            $event = TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => $data['event_type'] ?? 'CHECKPOINT',
                'status' => $newStatus,
                'location_name' => $data['location_name'],
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'event_time' => $eventTime,
                'description' => $data['description'],
                'created_by_user_id' => $actor?->id,
            ]);

            // Update shipment status and actual timestamps
            $oldShipment = $shipment->toArray();
            $shipmentUpdates = ['current_status' => $newStatus];

            if ($newStatus === Shipment::STATUS_IN_TRANSIT && !$shipment->actual_departure) {
                $shipmentUpdates['actual_departure'] = $eventTime;
            }

            if ($newStatus === Shipment::STATUS_DELIVERED) {
                $shipmentUpdates['actual_arrival'] = $eventTime;
            }

            if (!empty($data['estimated_arrival'])) {
                $shipmentUpdates['estimated_arrival'] = Carbon::parse($data['estimated_arrival']);
            }

            $shipment->update($shipmentUpdates);

            // Re-evaluate delay
            $this->etaService->updateShipmentDelay($shipment);

            // Create notification for shipment owner
            Notification::create([
                'user_id' => $shipment->user_id,
                'title' => "Shipment #{$shipment->shipment_number} Updated",
                'message' => "New status: {$newStatus} at {$data['location_name']}. {$data['description']}",
                'type' => $newStatus === Shipment::STATUS_DELIVERED ? 'SUCCESS' : ($newStatus === Shipment::STATUS_EXCEPTION ? 'WARNING' : 'INFO'),
                'link' => "/shipments/{$shipment->id}",
            ]);

            // Log audit
            AuditService::log('TRACKING_ADDED', $event, null, $event->toArray(), $actor);
            AuditService::log('SHIPMENT_UPDATED', $shipment, $oldShipment, $shipment->fresh()->toArray(), $actor);

            return $event;
        });
    }
}
