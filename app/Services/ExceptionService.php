<?php

namespace App\Services;

use App\Models\ShipmentException;
use App\Models\Shipment;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Services\EtaService;
use Illuminate\Support\Facades\DB;

class ExceptionService
{
    public function __construct(private EtaService $etaService) {}

    public function reportException(Shipment $shipment, array $data): ShipmentException
    {
        return DB::transaction(function () use ($shipment, $data) {
            $exception = $shipment->exceptions()->create([
                'reported_by'           => auth()->id(),
                'location_id'           => $data['location_id'] ?? null,
                'type'                  => $data['type'],
                'severity'              => $data['severity'] ?? 'medium',
                'status'                => 'open',
                'title'                 => $data['title'],
                'description'           => $data['description'],
                'delay_days'            => $data['delay_days'] ?? 0,
                'occurred_at'           => $data['occurred_at'] ?? now(),
                'expected_resolution_at' => $data['expected_resolution_at'] ?? null,
            ]);

            // Update shipment ETA if exception causes delay
            if (!empty($data['delay_days']) && $data['delay_days'] > 0) {
                $newEta = $this->etaService->getUpdatedEta($shipment, (int)$data['delay_days']);
                $shipment->update([
                    'estimated_arrival' => $newEta,
                    'eta_delay_days'    => $shipment->eta_delay_days + (int)$data['delay_days'],
                ]);
            }

            // Put shipment on hold if severity is high or critical
            if (in_array($data['severity'] ?? 'medium', ['high', 'critical'])) {
                if ($shipment->canTransitionTo(Shipment::STATUS_ON_HOLD)) {
                    $shipment->update(['status' => Shipment::STATUS_ON_HOLD]);
                }
            }

            // Notify customer
            Notification::create([
                'user_id'     => $shipment->customer_id,
                'shipment_id' => $shipment->id,
                'type'        => 'exception',
                'title'       => 'Shipment Exception Reported',
                'message'     => "An exception has been reported for shipment {$shipment->tracking_number}: {$data['title']}",
                'data'        => ['exception_id' => $exception->id, 'type' => $data['type']],
                'channel'     => 'in_app',
            ]);

            AuditLog::log('exception_reported', $shipment, [], $exception->toArray());

            return $exception->load(['reportedBy', 'location']);
        });
    }

    public function resolveException(ShipmentException $exception, array $data): ShipmentException
    {
        return DB::transaction(function () use ($exception, $data) {
            $exception->update([
                'status'           => 'resolved',
                'resolved_by'      => auth()->id(),
                'resolved_at'      => now(),
                'resolution_notes' => $data['resolution_notes'],
            ]);

            AuditLog::log('exception_resolved', $exception->shipment, [], $exception->toArray());

            return $exception->fresh();
        });
    }

    public function getOpenExceptions(array $filters = [])
    {
        $query = ShipmentException::with(['shipment', 'reportedBy', 'location'])
            ->where('status', '!=', 'closed');

        if (!empty($filters['severity'])) {
            $query->where('severity', $filters['severity']);
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->orderByRaw("FIELD(severity, 'critical', 'high', 'medium', 'low')")
                     ->orderBy('created_at', 'desc')
                     ->paginate(20);
    }
}
