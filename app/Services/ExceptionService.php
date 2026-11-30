<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    /**
     * Report a new shipment exception
     */
    public function reportException(Shipment $shipment, array $data, ?User $actor = null): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            $exception = ShipmentException::create([
                'shipment_id' => $shipment->id,
                'exception_type' => $data['exception_type'],
                'severity' => $data['severity'] ?? 'MEDIUM',
                'status' => ShipmentException::STATUS_OPEN,
                'description' => $data['description'],
                'detected_at' => Carbon::parse($data['detected_at'] ?? now()),
                'reported_by_user_id' => $actor?->id,
            ]);

            // Flag shipment with exception status or delay
            $oldShipment = $shipment->toArray();
            if ($shipment->current_status !== Shipment::STATUS_DELIVERED && $shipment->current_status !== Shipment::STATUS_CANCELLED) {
                $shipment->update([
                    'current_status' => Shipment::STATUS_EXCEPTION,
                    'is_delayed' => true,
                    'delay_severity' => $data['severity'] ?? 'MEDIUM',
                    'delay_reason' => "[Exception: {$data['exception_type']}] " . $data['description'],
                ]);
            }

            // Create notification for customer
            Notification::create([
                'user_id' => $shipment->user_id,
                'title' => "⚠️ Exception Reported on #{$shipment->shipment_number}",
                'message' => "Type: {$data['exception_type']} ({$exception->severity}). {$data['description']}",
                'type' => 'DANGER',
                'link' => "/shipments/{$shipment->id}",
            ]);

            // Notify operators and admins
            $staff = User::whereIn('role', ['admin', 'operator'])->get();
            foreach ($staff as $person) {
                Notification::create([
                    'user_id' => $person->id,
                    'title' => "Operational Exception: #{$shipment->shipment_number}",
                    'message' => "{$data['exception_type']} flagged on shipment. Attention required.",
                    'type' => 'WARNING',
                    'link' => "/shipments/{$shipment->id}",
                ]);
            }

            // Audit
            AuditService::log('EXCEPTION_REPORTED', $exception, null, $exception->toArray(), $actor);
            AuditService::log('SHIPMENT_FLAGGED_EXCEPTION', $shipment, $oldShipment, $shipment->fresh()->toArray(), $actor);

            return $exception;
        });
    }

    /**
     * Update or resolve exception
     */
    public function updateException(ShipmentException $exception, array $data, ?User $actor = null): ShipmentException
    {
        return DB::transaction(function () use ($exception, $data, $actor) {
            $old = $exception->toArray();
            $updates = [];

            if (isset($data['status'])) {
                $updates['status'] = $data['status'];
                if ($data['status'] === ShipmentException::STATUS_RESOLVED) {
                    $updates['resolved_at'] = now();
                }
            }

            if (isset($data['severity'])) {
                $updates['severity'] = $data['severity'];
            }

            if (isset($data['resolution_notes'])) {
                $updates['resolution_notes'] = $data['resolution_notes'];
            }

            $exception->update($updates);

            // If all exceptions on shipment are resolved and status was EXCEPTION, resume IN_TRANSIT
            $shipment = $exception->shipment;
            $hasOpenExceptions = $shipment->exceptions()
                ->whereIn('status', [ShipmentException::STATUS_OPEN, ShipmentException::STATUS_INVESTIGATING])
                ->exists();

            if (!$hasOpenExceptions && $shipment->current_status === Shipment::STATUS_EXCEPTION) {
                $shipment->update([
                    'current_status' => Shipment::STATUS_IN_TRANSIT,
                ]);
            }

            // Notification
            if ($exception->status === ShipmentException::STATUS_RESOLVED) {
                Notification::create([
                    'user_id' => $shipment->user_id,
                    'title' => "Exception Resolved on #{$shipment->shipment_number}",
                    'message' => "The issue ({$exception->exception_type}) has been resolved. Notes: " . ($exception->resolution_notes ?? 'No additional notes.'),
                    'type' => 'SUCCESS',
                    'link' => "/shipments/{$shipment->id}",
                ]);
            }

            AuditService::log('EXCEPTION_UPDATED', $exception, $old, $exception->fresh()->toArray(), $actor);

            return $exception;
        });
    }
}
