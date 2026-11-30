<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::withCount(['outboundShipments', 'inboundShipments'])->orderBy('name')->get();
        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('locations.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:locations,code'],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'type' => ['required', 'string', 'in:PORT,AIRPORT,WAREHOUSE,HUB,CUSTOMS'],
            'address' => ['nullable', 'string'],
        ]);

        $location = Location::create($validated);
        AuditService::log('LOCATION_CREATED', $location, null, $location->toArray(), Auth::user());

        return redirect()->route('locations.index')->with('success', 'Location created.');
    }

    public function edit(Location $location)
    {
        $this->authorizeAdmin();
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:locations,code,' . $location->id],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'type' => ['required', 'string', 'in:PORT,AIRPORT,WAREHOUSE,HUB,CUSTOMS'],
            'address' => ['nullable', 'string'],
        ]);

        $old = $location->toArray();
        $location->update($validated);
        AuditService::log('LOCATION_UPDATED', $location, $old, $location->fresh()->toArray(), Auth::user());

        return redirect()->route('locations.index')->with('success', 'Location updated.');
    }

    public function destroy(Location $location)
    {
        $this->authorizeAdmin();

        if ($location->outboundShipments()->exists() || $location->inboundShipments()->exists()) {
            return back()->with('error', 'Cannot delete location that has linked shipments.');
        }

        $old = $location->toArray();
        $location->delete();
        AuditService::log('LOCATION_DELETED', $location, $old, null, Auth::user());

        return redirect()->route('locations.index')->with('success', 'Location removed.');
    }

    private function authorizeAdmin(): void
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Administrator access required.');
        }
    }
}
