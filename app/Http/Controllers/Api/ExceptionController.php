<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShipmentException;
use App\Models\Shipment;
use App\Services\ExceptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExceptionController extends Controller
{
    public function __construct(private ExceptionService $exceptionService) {}

    public function index(Shipment $shipment): JsonResponse
    {
        $user = auth()->user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $exceptions = $shipment->exceptions()
            ->with(['reportedBy', 'resolvedBy', 'location'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['exceptions' => $exceptions]);
    }

    public function store(Request $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('update', $shipment);

        $validated = $request->validate([
            'type'                   => 'required|in:delay,damage,lost,customs_hold,address_issue,weather,mechanical,documentation,payment,other',
            'severity'               => 'required|in:low,medium,high,critical',
            'title'                  => 'required|string|max:255',
            'description'            => 'required|string',
            'delay_days'             => 'nullable|integer|min:0',
            'location_id'            => 'nullable|exists:locations,id',
            'occurred_at'            => 'nullable|date',
            'expected_resolution_at' => 'nullable|date',
        ]);

        try {
            $exception = $this->exceptionService->reportException($shipment, $validated);

            return response()->json([
                'message'   => 'Exception reported successfully.',
                'exception' => $exception,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to report exception: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, ShipmentException $exception): JsonResponse
    {
        $this->authorize('update', $exception->shipment);

        $validated = $request->validate([
            'status'           => 'sometimes|in:open,investigating,resolved,closed',
            'severity'         => 'sometimes|in:low,medium,high,critical',
            'resolution_notes' => 'sometimes|required_if:status,resolved|string',
        ]);

        if (isset($validated['status']) && $validated['status'] === 'resolved') {
            $exception = $this->exceptionService->resolveException($exception, $validated);
        } else {
            $exception->update($validated);
        }

        return response()->json([
            'message'   => 'Exception updated successfully.',
            'exception' => $exception->fresh()->load(['reportedBy', 'resolvedBy']),
        ]);
    }

    public function allOpen(Request $request): JsonResponse
    {
        $user = auth()->user();
        if (!$user->hasRole(['admin', 'operator'])) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $exceptions = $this->exceptionService->getOpenExceptions($request->all());

        return response()->json([
            'data'       => $exceptions->items(),
            'pagination' => [
                'total'        => $exceptions->total(),
                'current_page' => $exceptions->currentPage(),
                'last_page'    => $exceptions->lastPage(),
            ],
        ]);
    }
}
