<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShipmentException;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiExceptionController extends Controller
{
    public function __construct(
        protected ExceptionService $exceptionService
    ) {}

    public function update(Request $request, $id): JsonResponse
    {
        $exception = ShipmentException::find($id);
        if (!$exception) {
            return response()->json(['success' => false, 'message' => 'Exception not found.'], 404);
        }

        $user = $request->user();
        if (!in_array($user->role, ['admin', 'operator'])) {
            return response()->json(['success' => false, 'message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:OPEN,INVESTIGATING,RESOLVED'],
            'severity' => ['nullable', 'string', 'in:LOW,MEDIUM,HIGH'],
            'resolution_notes' => ['nullable', 'string'],
        ]);

        $this->exceptionService->updateException($exception, $validated, $user);

        return response()->json([
            'success' => true,
            'message' => 'Exception status updated successfully.',
            'data' => $exception->fresh(),
        ], 200);
    }
}
