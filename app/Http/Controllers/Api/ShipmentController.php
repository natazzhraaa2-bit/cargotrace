<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shipment\CreateShipmentRequest;
use App\Http\Requests\Shipment\UpdateShipmentRequest;
use App\Http\Requests\Shipment\UpdateStatusRequest;
use App\Http\Requests\Shipment\AddTrackingEventRequest;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Models\Shipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function __construct(
        private ShipmentService $shipmentService,
        private TrackingService $trackingService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search', 'status', 'carrier_id', 'transport_mode',
            'date_from', 'date_to', 'is_delayed', 'sort_by', 'sort_order',
        ]);

        $shipments = $this->shipmentService->getShipments($filters, $request->input('per_page', 15));

        return response()->json([
            'data'       => $shipments->items(),
            'pagination' => [
                'total'        => $shipments->total(),
                'per_page'     => $shipments->perPage(),
                'current_page' => $shipments->currentPage(),
                'last_page'    => $shipments->lastPage(),
                'from'         => $shipments->firstItem(),
                'to'           => $shipments->lastItem(),
            ],
        ]);
    }

    public function store(CreateShipmentRequest $request): JsonResponse
    {
        try {
            $shipment = $this->shipmentService->createShipment(
                $request->validated(),
                $request->user()->id
            );

            return response()->json([
                'message'  => 'Shipment created successfully.',
                'shipment' => $shipment,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create shipment: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show(Shipment $shipment): JsonResponse
    {
        $this->authorizeShipmentAccess($shipment);

        $shipment->load([
            'carrier', 'customer', 'originLocation', 'destinationLocation',
            'currentLocation', 'items', 'createdBy',
        ]);

        return response()->json(['shipment' => $shipment]);
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorizeShipmentAccess($shipment);

        try {
            $updated = $this->shipmentService->updateShipment($shipment, $request->validated());

            return response()->json([
                'message'  => 'Shipment updated successfully.',
                'shipment' => $updated,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update shipment: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Shipment $shipment): JsonResponse
    {
        $this->authorize('delete', $shipment);

        if ($shipment->status !== 'draft') {
            return response()->json([
                'message' => 'Only draft shipments can be deleted.',
            ], 422);
        }

        $shipment->delete();

        return response()->json([
            'message' => 'Shipment deleted successfully.',
        ]);
    }

    public function updateStatus(UpdateStatusRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('update', $shipment);

        try {
            $updated = $this->shipmentService->updateStatus(
                $shipment,
                $request->status,
                $request->validated()
            );

            return response()->json([
                'message'  => "Shipment status updated to '{$request->status}'.",
                'shipment' => $updated,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update status: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function tracking(Shipment $shipment): JsonResponse
    {
        $this->authorizeShipmentAccess($shipment);

        $events = $this->trackingService->getTimeline($shipment);
        $routePoints = $this->trackingService->getRoutePoints($shipment);

        return response()->json([
            'tracking_events' => $events,
            'route_points'    => $routePoints,
            'shipment'        => [
                'id'                 => $shipment->id,
                'tracking_number'    => $shipment->tracking_number,
                'status'             => $shipment->status,
                'estimated_arrival'  => $shipment->estimated_arrival?->toISOString(),
                'eta_delay_days'     => $shipment->eta_delay_days,
                'progress_percentage' => $shipment->progress_percentage,
            ],
        ]);
    }

    public function addTrackingEvent(AddTrackingEventRequest $request, Shipment $shipment): JsonResponse
    {
        $this->authorize('update', $shipment);

        $event = $this->trackingService->addEvent($shipment, array_merge(
            $request->validated(),
            ['created_by' => $request->user()->id, 'source' => 'manual']
        ));

        return response()->json([
            'message' => 'Tracking event added successfully.',
            'event'   => $event->load(['location', 'creator']),
        ], 201);
    }

    public function dashboard(): JsonResponse
    {
        $stats = $this->shipmentService->getDashboardStats();

        return response()->json(['stats' => $stats]);
    }

    private function authorizeShipmentAccess(Shipment $shipment): void
    {
        $user = auth()->user();
        if ($user->isCustomer() && $shipment->customer_id !== $user->id) {
            abort(403, 'You do not have access to this shipment.');
        }
    }
}
