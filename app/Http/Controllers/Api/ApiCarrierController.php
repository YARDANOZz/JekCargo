<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiCarrierController extends Controller
{
    public function index(): JsonResponse
    {
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        return response()->json([
            'success' => true,
            'data' => $carriers,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Forbidden. Admin access required.'], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:carriers,code'],
            'contact_email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'tracking_url_prefix' => ['nullable', 'url'],
            'carrier_type' => ['required', 'string', 'in:SEA,AIR,LAND,MULTIMODAL'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $carrier = Carrier::create($validated);
        AuditService::log('API_CARRIER_CREATED', $carrier, null, $carrier->toArray(), $user);

        return response()->json([
            'success' => true,
            'message' => 'Carrier created.',
            'data' => $carrier,
        ], 201);
    }
}
