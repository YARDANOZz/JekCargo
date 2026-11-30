<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TrackingEventController extends Controller
{
    public function __construct(
        protected TrackingService $trackingService
    ) {}

    public function store(Request $request, Shipment $shipment)
    {
        if (!in_array(Auth::user()->role, ['admin', 'operator'])) {
            abort(403, 'Unauthorized. Only operators or admins can add tracking events.');
        }

        $validated = $request->validate([
            'event_type' => ['required', 'string'],
            'status' => ['required', 'string'],
            'location_name' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'event_time' => ['required', 'date'],
            'description' => ['required', 'string'],
            'estimated_arrival' => ['nullable', 'date'],
        ]);

        $this->trackingService->addEvent($shipment, $validated, Auth::user());

        return redirect()->route('shipments.show', $shipment)
            ->with('success', 'Tracking event logged successfully.');
    }
}
