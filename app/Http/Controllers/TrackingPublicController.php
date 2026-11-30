<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class TrackingPublicController extends Controller
{
    public function __construct(
        protected WeatherService $weatherService
    ) {}

    public function index()
    {
        $stats = [
            'total_shipments' => Shipment::count(),
            'in_transit' => Shipment::where('current_status', Shipment::STATUS_IN_TRANSIT)->count(),
            'delivered' => Shipment::where('current_status', Shipment::STATUS_DELIVERED)->count(),
            'carriers_count' => Carrier::where('is_active', true)->count(),
        ];

        // Sample public shipments for demo tracking
        $sampleShipments = Shipment::with(['originLocation', 'destinationLocation', 'carrier'])
            ->latest()
            ->take(6)
            ->get();

        return view('public.index', compact('stats', 'sampleShipments'));
    }

    public function track(Request $request)
    {
        $shipmentNumber = trim($request->input('number', ''));

        if (empty($shipmentNumber)) {
            return redirect()->route('home')->with('error', 'Please enter a valid tracking number.');
        }

        $shipment = Shipment::with([
            'carrier',
            'originLocation',
            'destinationLocation',
            'currentLocation',
            'items',
            'trackingEvents.creator',
            'exceptions',
        ])->where('shipment_number', $shipmentNumber)->first();

        if (!$shipment) {
            return view('public.track', [
                'searchedNumber' => $shipmentNumber,
                'shipment' => null,
                'error' => "No shipment found matching tracking number '{$shipmentNumber}'. Please verify and try again.",
            ]);
        }

        // Live weather for origin & destination
        $originWeather = null;
        $destWeather = null;

        if ($shipment->originLocation) {
            $originWeather = $this->weatherService->getWeather(
                $shipment->originLocation->latitude,
                $shipment->originLocation->longitude
            );
        }

        if ($shipment->destinationLocation) {
            $destWeather = $this->weatherService->getWeather(
                $shipment->destinationLocation->latitude,
                $shipment->destinationLocation->longitude
            );
        }

        // Prepare map coordinates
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

        return view('public.track', [
            'searchedNumber' => $shipmentNumber,
            'shipment' => $shipment,
            'originWeather' => $originWeather,
            'destWeather' => $destWeather,
            'routePoints' => $routePoints,
        ]);
    }
}
