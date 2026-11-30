<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShipmentExceptionController extends Controller
{
    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = ShipmentException::with(['shipment.carrier', 'shipment.user', 'reporter']);

        if ($user->isCustomer()) {
            $query->whereHas('shipment', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('type')) {
            $query->where('exception_type', $request->input('type'));
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->input('severity'));
        }

        $exceptions = $query->latest('detected_at')->paginate(15)->withQueryString();

        return view('exceptions.index', compact('exceptions'));
    }

    public function store(Request $request, Shipment $shipment)
    {
        if (!in_array(Auth::user()->role, ['admin', 'operator'])) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'exception_type' => ['required', 'string'],
            'severity' => ['required', 'string', 'in:LOW,MEDIUM,HIGH'],
            'description' => ['required', 'string'],
            'detected_at' => ['required', 'date'],
        ]);

        $this->exceptionService->reportException($shipment, $validated, Auth::user());

        return redirect()->route('shipments.show', $shipment)
            ->with('warning', 'Exception reported and flagged on shipment.');
    }

    public function update(Request $request, ShipmentException $exception)
    {
        if (!in_array(Auth::user()->role, ['admin', 'operator'])) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:OPEN,INVESTIGATING,RESOLVED'],
            'severity' => ['nullable', 'string', 'in:LOW,MEDIUM,HIGH'],
            'resolution_notes' => ['nullable', 'string'],
        ]);

        $this->exceptionService->updateException($exception, $validated, Auth::user());

        return back()->with('success', 'Exception status updated.');
    }
}
