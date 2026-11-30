<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarrierController extends Controller
{
    public function index()
    {
        $carriers = Carrier::withCount('shipments')->orderBy('name')->get();
        return view('carriers.index', compact('carriers'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('carriers.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:carriers,code'],
            'contact_email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'tracking_url_prefix' => ['nullable', 'url'],
            'carrier_type' => ['required', 'string', 'in:SEA,AIR,LAND,MULTIMODAL'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $carrier = Carrier::create($validated);

        AuditService::log('CARRIER_CREATED', $carrier, null, $carrier->toArray(), Auth::user());

        return redirect()->route('carriers.index')->with('success', 'Carrier added successfully.');
    }

    public function edit(Carrier $carrier)
    {
        $this->authorizeAdmin();
        return view('carriers.edit', compact('carrier'));
    }

    public function update(Request $request, Carrier $carrier)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:carriers,code,' . $carrier->id],
            'contact_email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'tracking_url_prefix' => ['nullable', 'url'],
            'carrier_type' => ['required', 'string', 'in:SEA,AIR,LAND,MULTIMODAL'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $old = $carrier->toArray();
        $validated['is_active'] = $request->boolean('is_active');
        $carrier->update($validated);

        AuditService::log('CARRIER_UPDATED', $carrier, $old, $carrier->fresh()->toArray(), Auth::user());

        return redirect()->route('carriers.index')->with('success', 'Carrier updated successfully.');
    }

    public function destroy(Carrier $carrier)
    {
        $this->authorizeAdmin();

        if ($carrier->shipments()->exists()) {
            return back()->with('error', 'Cannot delete carrier with linked shipments.');
        }

        $old = $carrier->toArray();
        $carrier->delete();
        AuditService::log('CARRIER_DELETED', $carrier, $old, null, Auth::user());

        return redirect()->route('carriers.index')->with('success', 'Carrier removed.');
    }

    private function authorizeAdmin(): void
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized. Administrator access required.');
        }
    }
}
