<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use Illuminate\Support\Collection;

class TrackingService
{
    public function addEvent(Shipment $shipment, array $data): TrackingEvent
    {
        // Tracking events are immutable - never overwrite existing events
        $event = $shipment->trackingEvents()->create([
            'shipment_id'   => $shipment->id,
            'location_id'   => $data['location_id'] ?? null,
            'created_by'    => $data['created_by'] ?? auth()->id(),
            'event_code'    => $data['event_code'] ?? null,
            'status'        => $data['status'],
            'description'   => $data['description'],
            'details'       => $data['details'] ?? null,
            'occurred_at'   => $data['occurred_at'] ?? now(),
            'vessel_name'   => $data['vessel_name'] ?? null,
            'flight_number' => $data['flight_number'] ?? null,
            'vehicle_plate' => $data['vehicle_plate'] ?? null,
            'latitude'      => $data['latitude'] ?? null,
            'longitude'     => $data['longitude'] ?? null,
            'source'        => $data['source'] ?? 'manual',
            'raw_data'      => $data['raw_data'] ?? null,
        ]);

        return $event;
    }

    public function getTimeline(Shipment $shipment): Collection
    {
        return $shipment->trackingEvents()
            ->with(['location', 'creator'])
            ->orderBy('occurred_at', 'desc')
            ->get();
    }

    public function getRoutePoints(Shipment $shipment): array
    {
        $shipment->loadMissing([
            'originLocation',
            'destinationLocation',
            'currentLocation',
            'customer',
            'carrier',
        ]);

        $points = [];
        $latestEvent = $shipment->trackingEvents()->orderBy('occurred_at', 'desc')->first();

        // 1. Origin (Sender / Pengirim)
        if ($shipment->originLocation && $shipment->originLocation->latitude !== null && $shipment->originLocation->longitude !== null) {
            $orig = $shipment->originLocation;
            $points[] = [
                'lat'           => (float) $orig->latitude,
                'lng'           => (float) $orig->longitude,
                'type'          => 'origin',
                'role_label'    => 'Origin (Sender)',
                'shipment_id'   => $shipment->tracking_number,
                'party_name'    => $shipment->carrier->name ?? 'Shipper',
                'name'          => $orig->name,
                'address'       => $this->formatAddress($orig),
                'city_country'  => $this->formatCityCountry($orig),
                'status'        => $shipment->status,
                'time'          => ($shipment->shipped_at ?? $shipment->created_at)?->toIso8601String(),
            ];
        }

        // 2. Historical Waypoints with actual coordinates
        $events = $shipment->trackingEvents()
            ->with('location')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('occurred_at')
            ->get();

        foreach ($events as $event) {
            $loc = $event->location;
            $points[] = [
                'lat'          => (float) $event->latitude,
                'lng'          => (float) $event->longitude,
                'type'         => 'waypoint',
                'role_label'   => 'Transit Waypoint',
                'shipment_id'  => $shipment->tracking_number,
                'party_name'   => $shipment->carrier->name ?? 'Carrier',
                'name'         => $event->description,
                'address'      => $loc ? $this->formatAddress($loc) : $event->description,
                'city_country' => $loc ? $this->formatCityCountry($loc) : 'In Transit',
                'status'       => $event->status,
                'time'         => $event->occurred_at->toIso8601String(),
            ];
        }

        // 3. Current Location (Posisi Terkini)
        if ($shipment->currentLocation && $shipment->currentLocation->latitude !== null && $shipment->currentLocation->longitude !== null) {
            $curr = $shipment->currentLocation;
            $points[] = [
                'lat'          => (float) $curr->latitude,
                'lng'          => (float) $curr->longitude,
                'type'         => 'current',
                'role_label'   => 'Current Location',
                'shipment_id'  => $shipment->tracking_number,
                'party_name'   => $shipment->carrier->name ?? 'Carrier',
                'name'         => $curr->name,
                'address'      => $this->formatAddress($curr),
                'city_country' => $this->formatCityCountry($curr),
                'status'       => $shipment->status,
                'time'         => ($latestEvent?->occurred_at ?? $shipment->updated_at)?->toIso8601String(),
            ];
        }

        // 4. Destination (Recipient / Penerima)
        if ($shipment->destinationLocation && $shipment->destinationLocation->latitude !== null && $shipment->destinationLocation->longitude !== null) {
            $dest = $shipment->destinationLocation;
            $points[] = [
                'lat'          => (float) $dest->latitude,
                'lng'          => (float) $dest->longitude,
                'type'         => 'destination',
                'role_label'   => 'Destination (Recipient)',
                'shipment_id'  => $shipment->tracking_number,
                'party_name'   => $shipment->customer->name ?? 'Recipient',
                'name'         => $dest->name,
                'address'      => $this->formatAddress($dest),
                'city_country' => $this->formatCityCountry($dest),
                'status'       => $shipment->status,
                'time'         => ($shipment->actual_arrival ?? $shipment->estimated_arrival)?->toIso8601String(),
            ];
        }

        return $points;
    }

    private function formatAddress(object $location): string
    {
        return implode(', ', array_filter([
            $location->name,
            $location->city,
            $location->state,
            $location->country,
        ]));
    }

    private function formatCityCountry(object $location): string
    {
        return implode(', ', array_filter([
            $location->city ?? $location->name,
            $location->country,
        ]));
    }
}
