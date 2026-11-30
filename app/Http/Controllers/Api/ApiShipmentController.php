<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected TrackingService $trackingService,
        protected ExceptionService $exceptionService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Shipment::with(['carrier', 'originLocation', 'destinationLocation', 'currentLocation', 'user']);

        // Customer isolation
        if ($user->isCustomer()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('current_status', $request->input('status'));
        }

        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->input('carrier_id'));
        }

        if ($request->filled('is_delayed')) {
            $query->where('is_delayed', $request->boolean('is_delayed'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('shipment_number', 'like', "%{$search}%");
        }

        $perPage = min((int) $request->input('per_page', 15), 100);
        $shipments = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $shipments->items(),
            'meta' => [
                'current_page' => $shipments->currentPage(),
                'last_page' => $shipments->lastPage(),
                'per_page' => $shipments->perPage(),
                'total' => $shipments->total(),
            ],
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user->isCustomer()) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Customer accounts cannot create shipments directly via API.',
            ], 403);
        }

        $validated = $request->validate([
            'shipment_number' => ['nullable', 'string', 'unique:shipments,shipment_number'],
            'user_id' => ['required', 'exists:users,id'],
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id'],
            'destination_location_id' => ['required', 'exists:locations,id', 'different:origin_location_id'],
            'cargo_type' => ['required', 'string'],
            'weight_kg' => ['required', 'numeric', 'min:0'],
            'volume_cbm' => ['required', 'numeric', 'min:0'],
            'expected_departure' => ['required', 'date'],
            'expected_arrival' => ['required', 'date', 'after:expected_departure'],
            'estimated_arrival' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['nullable', 'array'],
            'items.*.item_name' => ['required_with:items', 'string'],
            'items.*.quantity' => ['required_with:items', 'integer', 'min:1'],
            'items.*.weight_kg' => ['nullable', 'numeric', 'min:0'],
            'items.*.volume_cbm' => ['nullable', 'numeric', 'min:0'],
            'items.*.hs_code' => ['nullable', 'string'],
        ]);

        $shipment = $this->shipmentService->createShipment($validated, $user);

        return response()->json([
            'success' => true,
            'message' => 'Shipment successfully created.',
            'data' => $shipment,
        ], 201);
    }

    public function show(Request $request, $id): JsonResponse
    {
        $shipment = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
            'currentLocation',
            'items',
            'trackingEvents',
            'exceptions',
            'user:id,name,email,company',
        ])->find($id);

        if (!$shipment) {
            return response()->json([
                'success' => false,
                'message' => 'Shipment not found.',
            ], 404);
        }

        $user = $request->user();
        if ($user->isCustomer() && $shipment->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. You do not have permission to view this shipment.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $shipment,
        ], 200);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $user = $request->user();
        if ($user->isCustomer()) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['nullable', 'exists:locations,id'],
            'destination_location_id' => ['nullable', 'exists:locations,id'],
            'cargo_type' => ['nullable', 'string'],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'volume_cbm' => ['nullable', 'numeric', 'min:0'],
            'expected_departure' => ['nullable', 'date'],
            'expected_arrival' => ['nullable', 'date'],
            'estimated_arrival' => ['nullable', 'date'],
            'current_status' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->shipmentService->updateShipment($shipment, $validated, $user);

        return response()->json([
            'success' => true,
            'message' => 'Shipment updated.',
            'data' => $shipment->fresh(),
        ], 200);
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $user = $request->user();
        if (!in_array($user->role, ['admin', 'operator'])) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        try {
            $this->shipmentService->deleteShipment($shipment, $user);
            return response()->json(['success' => true, 'message' => 'Shipment deleted.'], 200);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function tracking(Request $request, $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $user = $request->user();
        if ($user->isCustomer() && $shipment->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $events = $shipment->trackingEvents()->orderBy('event_time', 'asc')->get();

        return response()->json([
            'success' => true,
            'shipment_number' => $shipment->shipment_number,
            'current_status' => $shipment->current_status,
            'data' => $events,
        ], 200);
    }

    public function storeTracking(Request $request, $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $user = $request->user();
        if (!in_array($user->role, ['admin', 'operator'])) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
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

        try {
            $event = $this->trackingService->addEvent($shipment, $validated, $user);

            return response()->json([
                'success' => true,
                'message' => 'Tracking event registered.',
                'data' => $event,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function exceptions(Request $request, $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $user = $request->user();
        if ($user->isCustomer() && $shipment->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $exceptions = $shipment->exceptions()->orderBy('detected_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $exceptions,
        ], 200);
    }

    public function storeException(Request $request, $id): JsonResponse
    {
        $shipment = Shipment::find($id);
        if (!$shipment) {
            return response()->json(['success' => false, 'message' => 'Shipment not found.'], 404);
        }

        $user = $request->user();
        if (!in_array($user->role, ['admin', 'operator'])) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'exception_type' => ['required', 'string'],
            'severity' => ['required', 'string', 'in:LOW,MEDIUM,HIGH'],
            'description' => ['required', 'string'],
            'detected_at' => ['required', 'date'],
        ]);

        $exception = $this->exceptionService->reportException($shipment, $validated, $user);

        return response()->json([
            'success' => true,
            'message' => 'Exception logged.',
            'data' => $exception,
        ], 201);
    }
}
