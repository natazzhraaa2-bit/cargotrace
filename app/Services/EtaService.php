<?php

namespace App\Services;

use App\Models\Location;
use Carbon\Carbon;

class EtaService
{
    private array $defaultTransitDays = [
        'air'        => ['base' => 3, 'per_1000km' => 0.5],
        'sea'        => ['base' => 14, 'per_1000km' => 2],
        'land'       => ['base' => 2, 'per_1000km' => 0.3],
        'multimodal' => ['base' => 7, 'per_1000km' => 1],
    ];

    public function getDelayThresholdHours(): int
    {
        return (int) config('cargotrace.delay_threshold_hours', 12);
    }

    public function calculateEta(
        int $originId,
        int $destinationId,
        string $transportMode,
        string|Carbon $shippedAt
    ): Carbon {
        $origin = Location::find($originId);
        $destination = Location::find($destinationId);

        $shippedAt = $shippedAt instanceof Carbon ? $shippedAt : Carbon::parse($shippedAt);

        $transitDays = $this->estimateTransitDays($origin, $destination, $transportMode);
        $transitDays = $this->applyBuffers($transitDays, $transportMode, $shippedAt);

        return $shippedAt->copy()->addDays((int) ceil($transitDays));
    }

    public function calculateDelay(object $shipment): int
    {
        if (!$shipment->estimated_arrival || !$shipment->actual_arrival) {
            return 0;
        }

        $eta = $shipment->estimated_arrival instanceof Carbon
            ? $shipment->estimated_arrival
            : Carbon::parse($shipment->estimated_arrival);

        $actual = $shipment->actual_arrival instanceof Carbon
            ? $shipment->actual_arrival
            : Carbon::parse($shipment->actual_arrival);

        return (int) ceil($eta->floatDiffInDays($actual, false));
    }

    /**
     * Deterministic delay evaluation with configurable threshold and severity rules.
     * Rules (from PPT): 0-6h = LOW, >6-24h = MEDIUM, >24h = HIGH.
     */
    public function evaluateDelay(object $shipment, ?Carbon $expectedArrival = null): array
    {
        $thresholdHours = $this->getDelayThresholdHours();
        $eta = $shipment->estimated_arrival ? Carbon::parse($shipment->estimated_arrival) : null;
        $actual = $shipment->actual_arrival ? Carbon::parse($shipment->actual_arrival) : null;

        $delayHours = 0;
        $reason = 'On schedule';

        if ($eta && $expectedArrival && $eta->greaterThan($expectedArrival)) {
            $delayHours = (int) ceil($expectedArrival->floatDiffInHours($eta, false));
            $reason = "Estimated arrival exceeds expected arrival by {$delayHours}h (threshold: {$thresholdHours}h).";
        } elseif ($eta && $actual && $actual->greaterThan($eta)) {
            $delayHours = (int) ceil($eta->floatDiffInHours($actual, false));
            $reason = "Actual arrival exceeded ETA by {$delayHours}h (threshold: {$thresholdHours}h).";
        } elseif ($eta && !$actual && !in_array($shipment->status, ['delivered', 'cancelled']) && $eta->isPast()) {
            $delayHours = (int) ceil($eta->floatDiffInHours(now(), false));
            $reason = "ETA passed {$delayHours}h ago without delivery (threshold: {$thresholdHours}h).";
        } elseif (($shipment->eta_delay_days ?? 0) > 0) {
            $delayHours = (int) $shipment->eta_delay_days * 24;
            $reason = "Recorded delay of {$shipment->eta_delay_days} day(s) ({$delayHours}h).";
        }

        $isDelayed = $delayHours > $thresholdHours;
        $lowMax = (int) config('cargotrace.severity_rules.low_max_hours', 6);
        $medMax = (int) config('cargotrace.severity_rules.medium_max_hours', 24);

        $severity = match (true) {
            $delayHours <= 0 => 'NONE',
            $delayHours <= $lowMax => 'LOW',
            $delayHours <= $medMax => 'MEDIUM',
            default => 'HIGH',
        };

        return [
            'is_delayed'      => $isDelayed,
            'delay_hours'     => max(0, $delayHours),
            'severity'        => $severity,
            'threshold_hours' => $thresholdHours,
            'reason'          => $reason,
        ];
    }

    public function isDelayed(object $shipment): bool
    {
        return $this->evaluateDelay($shipment)['is_delayed'];
    }

    public function getUpdatedEta(object $shipment, int $additionalDelayDays): Carbon
    {
        $baseEta = $shipment->estimated_arrival
            ? Carbon::parse($shipment->estimated_arrival)
            : now();

        return $baseEta->addDays($additionalDelayDays);
    }

    private function estimateTransitDays(?Location $origin, ?Location $destination, string $mode): float
    {
        $config = $this->defaultTransitDays[$mode] ?? $this->defaultTransitDays['sea'];
        $baseDays = $config['base'];

        if ($origin && $destination && $origin->latitude && $destination->latitude) {
            $distanceKm = $this->haversineDistance(
                $origin->latitude, $origin->longitude,
                $destination->latitude, $destination->longitude
            );
            $baseDays += ($distanceKm / 1000) * $config['per_1000km'];
        }

        return $baseDays;
    }

    private function applyBuffers(float $days, string $mode, Carbon $shippedAt): float
    {
        $days += 2;

        if (in_array($shippedAt->month, [11, 12])) {
            $days *= 1.2;
        }

        if (in_array($mode, ['air', 'land'])) {
            $businessDays = 0;
            $current = $shippedAt->copy();
            $count = 0;
            while ($count < (int) ceil($days)) {
                $current->addDay();
                if (!$current->isWeekend()) {
                    $count++;
                }
                $businessDays++;
                if ($businessDays > 365) {
                    break;
                }
            }
            return $businessDays;
        }

        return $days;
    }

    private function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $R * $c;
    }
}
