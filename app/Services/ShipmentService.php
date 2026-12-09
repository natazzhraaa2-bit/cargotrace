<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Services\EtaService;
use App\Services\TrackingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ShipmentService
{
    public function __construct(
        private EtaService $etaService,
        private TrackingService $trackingService,
    ) {}

    public function createShipment(array $data, int $createdBy): Shipment
    {
        return DB::transaction(function () use ($data, $createdBy) {
            $carrier = \App\Models\Carrier::findOrFail($data['carrier_id']);

            $data['created_by'] = $createdBy;
            $data['tracking_number'] = Shipment::generateTrackingNumber($carrier->code);
            $data['status'] = Shipment::STATUS_DRAFT;

            if (isset($data['shipped_at']) && isset($data['origin_location_id']) && isset($data['destination_location_id'])) {
                $data['estimated_arrival'] = $this->etaService->calculateEta(
                    $data['origin_location_id'],
                    $data['destination_location_id'],
                    $data['transport_mode'] ?? 'sea',
                    $data['shipped_at']
                );
            }

            $shipment = Shipment::create($data);

            if (!empty($data['items'])) {
                foreach ($data['items'] as $itemData) {
                    $shipment->items()->create($itemData);
                }
            }

            // Create initial tracking event
            $this->trackingService->addEvent($shipment, [
                'status' => Shipment::STATUS_DRAFT,
                'description' => 'Shipment created and pending processing.',
                'occurred_at' => now(),
                'source' => 'system',
                'created_by' => $createdBy,
            ]);

            AuditLog::log('create', $shipment, [], $shipment->toArray());

            return $shipment->load(['carrier', 'customer', 'originLocation', 'destinationLocation', 'items']);
        });
    }

    public function updateShipment(Shipment $shipment, array $data): Shipment
    {
        return DB::transaction(function () use ($shipment, $data) {
            $oldValues = $shipment->toArray();

            // Recalculate ETA if relevant fields change
            if (isset($data['shipped_at']) || isset($data['transport_mode'])) {
                $originId = $data['origin_location_id'] ?? $shipment->origin_location_id;
                $destId = $data['destination_location_id'] ?? $shipment->destination_location_id;
                $mode = $data['transport_mode'] ?? $shipment->transport_mode;
                $shippedAt = $data['shipped_at'] ?? $shipment->shipped_at;

                $data['estimated_arrival'] = $this->etaService->calculateEta(
                    $originId, $destId, $mode, $shippedAt
                );
            }

            $shipment->update($data);

            AuditLog::log('update', $shipment, $oldValues, $shipment->fresh()->toArray());

            return $shipment->fresh()->load(['carrier', 'customer', 'originLocation', 'destinationLocation']);
        });
    }

    public function updateStatus(Shipment $shipment, string $newStatus, array $eventData = []): Shipment
    {
        if (!$shipment->canTransitionTo($newStatus)) {
            throw new \InvalidArgumentException(
                "Cannot transition shipment from '{$shipment->status}' to '{$newStatus}'."
            );
        }

        return DB::transaction(function () use ($shipment, $newStatus, $eventData) {
            $oldStatus = $shipment->status;

            $updateData = ['status' => $newStatus];

            if ($newStatus === Shipment::STATUS_PICKED_UP && !$shipment->shipped_at) {
                $updateData['shipped_at'] = now();
            }

            if ($newStatus === Shipment::STATUS_DELIVERED) {
                $updateData['actual_arrival'] = now();
                $updateData['eta_delay_days'] = $this->etaService->calculateDelay($shipment);
            }

            if (isset($eventData['location_id'])) {
                $updateData['current_location_id'] = $eventData['location_id'];
            }

            $shipment->update($updateData);

            // Add tracking event (strip null/empty values so defaults are preserved)
            $cleanEventData = array_filter(
                $eventData,
                fn ($value) => $value !== null && $value !== ''
            );

            $this->trackingService->addEvent($shipment, array_merge([
                'status' => $newStatus,
                'description' => "Status updated to: " . str_replace('_', ' ', $newStatus),
                'occurred_at' => now(),
                'source' => 'manual',
                'created_by' => auth()->id(),
            ], $cleanEventData));

            // Create notification for customer
            $this->notifyCustomer($shipment, $newStatus, $oldStatus);

            AuditLog::log('status_update', $shipment, ['status' => $oldStatus], ['status' => $newStatus]);

            return $shipment->fresh();
        });
    }

    public function getShipments(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Shipment::with(['carrier', 'customer', 'originLocation', 'destinationLocation']);

        // Role-based filtering
        $user = auth()->user();
        if ($user && $user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        // Apply filters
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if (!empty($filters['status'])) {
            $query->whereIn('status', (array)$filters['status']);
        }

        if (!empty($filters['carrier_id'])) {
            $query->where('carrier_id', $filters['carrier_id']);
        }

        if (!empty($filters['transport_mode'])) {
            $query->where('transport_mode', $filters['transport_mode']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (!empty($filters['is_delayed'])) {
            $query->where('eta_delay_days', '>', 0);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $allowedSorts = ['created_at', 'tracking_number', 'status', 'estimated_arrival', 'shipped_at'];

        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        }

        return $query->paginate($perPage);
    }

    public function getDashboardStats(): array
    {
        $user = auth()->user();
        $baseQuery = Shipment::query();

        if ($user && $user->isCustomer()) {
            $baseQuery->where('customer_id', $user->id);
        }

        $total = (clone $baseQuery)->count();
        $inTransit = (clone $baseQuery)->where('status', 'in_transit')->count();
        $delivered = (clone $baseQuery)->where('status', 'delivered')->count();
        $delayed = (clone $baseQuery)->where('eta_delay_days', '>', 0)->count();
        $exceptions = (clone $baseQuery)->whereHas('exceptions', fn($q) => $q->where('status', 'open'))->count();

        // Shipments by status
        $byStatus = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Monthly trend (last 6 months)
        $monthlyTrend = (clone $baseQuery)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count")
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // By transport mode
        $byMode = (clone $baseQuery)
            ->selectRaw('transport_mode, COUNT(*) as count')
            ->groupBy('transport_mode')
            ->pluck('count', 'transport_mode')
            ->toArray();

        // By carrier
        $byCarrier = (clone $baseQuery)
            ->selectRaw('carrier_id, COUNT(*) as count')
            ->with('carrier:id,name')
            ->groupBy('carrier_id')
            ->get()
            ->map(fn($s) => ['name' => $s->carrier->name ?? 'Unknown', 'count' => $s->count])
            ->toArray();

        return compact('total', 'inTransit', 'delivered', 'delayed', 'exceptions', 'byStatus', 'monthlyTrend', 'byMode', 'byCarrier');
    }

    private function notifyCustomer(Shipment $shipment, string $newStatus, string $oldStatus): void
    {
        $messages = [
            'picked_up'        => "Your shipment {$shipment->tracking_number} has been picked up.",
            'in_transit'       => "Your shipment {$shipment->tracking_number} is now in transit.",
            'at_customs'       => "Your shipment {$shipment->tracking_number} is at customs clearance.",
            'out_for_delivery' => "Your shipment {$shipment->tracking_number} is out for delivery today!",
            'delivered'        => "Your shipment {$shipment->tracking_number} has been delivered successfully.",
            'failed_delivery'  => "Delivery attempt for {$shipment->tracking_number} has failed. We will retry.",
            'on_hold'          => "Your shipment {$shipment->tracking_number} is on hold. Please check for details.",
        ];

        if (!isset($messages[$newStatus])) return;

        Notification::create([
            'user_id'     => $shipment->customer_id,
            'shipment_id' => $shipment->id,
            'type'        => 'status_update',
            'title'       => 'Shipment Status Updated',
            'message'     => $messages[$newStatus],
            'data'        => ['old_status' => $oldStatus, 'new_status' => $newStatus],
            'channel'     => 'in_app',
        ]);
    }
}
