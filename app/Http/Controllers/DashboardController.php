<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\EtaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(
        protected EtaService $etaService
    ) {}

    public function index()
    {
        $user = Auth::user();
        $isCustomer = $user->isCustomer();

        // Base query depending on role
        $shipmentQuery = Shipment::query();
        if ($isCustomer) {
            $shipmentQuery->where('user_id', $user->id);
        }

        $totalShipments = (clone $shipmentQuery)->count();
        $inTransitCount = (clone $shipmentQuery)->where('current_status', Shipment::STATUS_IN_TRANSIT)->count();
        $deliveredCount = (clone $shipmentQuery)->where('current_status', Shipment::STATUS_DELIVERED)->count();
        $delayedCount = (clone $shipmentQuery)->where('is_delayed', true)->count();

        // Exceptions
        $openExceptionsQuery = ShipmentException::whereIn('status', ['OPEN', 'INVESTIGATING']);
        if ($isCustomer) {
            $openExceptionsQuery->whereHas('shipment', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }
        $openExceptionsCount = $openExceptionsQuery->count();

        // Status counts for Chart.js
        $statusCounts = (clone $shipmentQuery)
            ->select('current_status', DB::raw('count(*) as total'))
            ->groupBy('current_status')
            ->pluck('total', 'current_status')
            ->toArray();

        // Carrier distribution for Chart.js
        $carrierCounts = (clone $shipmentQuery)
            ->join('carriers', 'shipments.carrier_id', '=', 'carriers.id')
            ->select('carriers.name', DB::raw('count(*) as total'))
            ->groupBy('carriers.name')
            ->pluck('total', 'carriers.name')
            ->toArray();

        // Operational metrics
        $metrics = $this->etaService->getPerformanceMetrics();

        // Recent shipments
        $recentShipments = (clone $shipmentQuery)
            ->with(['carrier', 'originLocation', 'destinationLocation', 'user'])
            ->latest()
            ->take(8)
            ->get();

        // Active exceptions
        $activeExceptions = (clone $openExceptionsQuery)
            ->with(['shipment', 'reporter'])
            ->latest('detected_at')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'openExceptionsCount',
            'statusCounts',
            'carrierCounts',
            'metrics',
            'recentShipments',
            'activeExceptions',
            'isCustomer'
        ));
    }
}
