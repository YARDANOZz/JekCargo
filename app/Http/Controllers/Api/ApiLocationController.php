<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiLocationController extends Controller
{
    public function index(): JsonResponse
    {
        $locations = Location::orderBy('name')->get();
        return response()->json([
            'success' => true,
            'data' => $locations,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Forbidden. Admin access required.'], 403);
        }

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
        AuditService::log('API_LOCATION_CREATED', $location, null, $location->toArray(), $user);

        return response()->json([
            'success' => true,
            'message' => 'Location created.',
            'data' => $location,
        ], 201);
    }
}
