<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use App\Services\ShipmentService;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected WeatherService $weatherService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Shipment::with(['carrier', 'originLocation', 'destinationLocation', 'user']);

        // Customer access isolation
        if ($user->isCustomer()) {
            $query->where('user_id', $user->id);
        }

        // Search & Filters
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('shipment_number', 'like', "%{$search}%")
                  ->orWhere('cargo_type', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('current_status', $request->input('status'));
        }

        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->input('carrier_id'));
        }

        if ($request->filled('origin_id')) {
            $query->where('origin_location_id', $request->input('origin_id'));
        }

        if ($request->filled('destination_id')) {
            $query->where('destination_location_id', $request->input('destination_id'));
        }

        if ($request->filled('is_delayed')) {
            $query->where('is_delayed', $request->boolean('is_delayed'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('expected_departure', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('expected_arrival', '<=', $request->input('date_to'));
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $allowedSorts = ['created_at', 'shipment_number', 'expected_departure', 'expected_arrival', 'delay_hours'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $shipments = $query->paginate(10)->withQueryString();

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('shipments.index', compact('shipments', 'carriers', 'locations'));
    }

    public function create()
    {
        $this->authorizeOperatorOrAdmin();

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();

        return view('shipments.create', compact('carriers', 'locations', 'customers'));
    }

    public function store(Request $request)
    {
        $this->authorizeOperatorOrAdmin();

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
            'items.*.description' => ['nullable', 'string'],
        ]);

        $shipment = $this->shipmentService->createShipment($validated, Auth::user());

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Shipment #{$shipment->shipment_number} created successfully.");
    }

    public function show(Shipment $shipment)
    {
        $user = Auth::user();

        // Customer access authorization rule
        if ($user->isCustomer() && $shipment->user_id !== $user->id) {
            abort(403, 'Unauthorized. You do not have access to view this shipment.');
        }

        $shipment->load([
            'carrier',
            'originLocation',
            'destinationLocation',
            'currentLocation',
            'user',
            'items',
            'trackingEvents.creator',
            'exceptions.reporter',
        ]);

        // Weather
        $originWeather = $shipment->originLocation
            ? $this->weatherService->getWeather($shipment->originLocation->latitude, $shipment->originLocation->longitude)
            : null;

        $destWeather = $shipment->destinationLocation
            ? $this->weatherService->getWeather($shipment->destinationLocation->latitude, $shipment->destinationLocation->longitude)
            : null;

        // Map Route Points
        $routePoints = [];
        if ($shipment->originLocation) {
            $routePoints[] = [
                'type' => 'origin',
                'name' => $shipment->originLocation->name,
                'city' => $shipment->originLocation->city,
                'lat' => $shipment->originLocation->latitude,
                'lng' => $shipment->originLocation->longitude,
            ];
        }

        foreach ($shipment->trackingEvents as $ev) {
            if ($ev->latitude && $ev->longitude) {
                $routePoints[] = [
                    'type' => 'checkpoint',
                    'name' => $ev->location_name,
                    'status' => $ev->status,
                    'time' => $ev->event_time->format('d M Y H:i'),
                    'lat' => $ev->latitude,
                    'lng' => $ev->longitude,
                    'desc' => $ev->description,
                ];
            }
        }

        if ($shipment->destinationLocation) {
            $routePoints[] = [
                'type' => 'destination',
                'name' => $shipment->destinationLocation->name,
                'city' => $shipment->destinationLocation->city,
                'lat' => $shipment->destinationLocation->latitude,
                'lng' => $shipment->destinationLocation->longitude,
            ];
        }

        $locations = Location::orderBy('name')->get();

        return view('shipments.show', compact('shipment', 'originWeather', 'destWeather', 'routePoints', 'locations'));
    }

    public function edit(Shipment $shipment)
    {
        $this->authorizeOperatorOrAdmin();

        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();

        return view('shipments.edit', compact('shipment', 'carriers', 'locations', 'customers'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $this->authorizeOperatorOrAdmin();

        $validated = $request->validate([
            'carrier_id' => ['nullable', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'exists:locations,id'],
            'destination_location_id' => ['required', 'exists:locations,id', 'different:origin_location_id'],
            'current_location_id' => ['nullable', 'exists:locations,id'],
            'cargo_type' => ['required', 'string'],
            'weight_kg' => ['required', 'numeric', 'min:0'],
            'volume_cbm' => ['required', 'numeric', 'min:0'],
            'expected_departure' => ['required', 'date'],
            'expected_arrival' => ['required', 'date'],
            'estimated_arrival' => ['required', 'date'],
            'current_status' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->shipmentService->updateShipment($shipment, $validated, Auth::user());

        return redirect()->route('shipments.show', $shipment)
            ->with('success', "Shipment #{$shipment->shipment_number} updated successfully.");
    }

    public function destroy(Shipment $shipment)
    {
        $this->authorizeOperatorOrAdmin();

        $this->shipmentService->deleteShipment($shipment, Auth::user());

        return redirect()->route('shipments.index')
            ->with('success', "Shipment #{$shipment->shipment_number} deleted.");
    }

    private function authorizeOperatorOrAdmin(): void
    {
        if (!in_array(Auth::user()->role, ['admin', 'operator'])) {
            abort(403, 'Unauthorized action. Only operators or administrators can perform this action.');
        }
    }
}
