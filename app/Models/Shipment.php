<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT           = 'draft';
    public const STATUS_PENDING         = 'pending';
    public const STATUS_PICKED_UP       = 'picked_up';
    public const STATUS_IN_TRANSIT      = 'in_transit';
    public const STATUS_AT_CUSTOMS      = 'at_customs';
    public const STATUS_OUT_FOR_DELIVERY = 'out_for_delivery';
    public const STATUS_DELIVERED       = 'delivered';
    public const STATUS_FAILED_DELIVERY = 'failed_delivery';
    public const STATUS_RETURNED        = 'returned';
    public const STATUS_CANCELLED       = 'cancelled';
    public const STATUS_ON_HOLD         = 'on_hold';

    // Valid status transitions
    public const STATUS_TRANSITIONS = [
        self::STATUS_DRAFT           => [self::STATUS_PENDING, self::STATUS_CANCELLED],
        self::STATUS_PENDING         => [self::STATUS_PICKED_UP, self::STATUS_CANCELLED],
        self::STATUS_PICKED_UP       => [self::STATUS_IN_TRANSIT, self::STATUS_ON_HOLD, self::STATUS_CANCELLED],
        self::STATUS_IN_TRANSIT      => [self::STATUS_AT_CUSTOMS, self::STATUS_OUT_FOR_DELIVERY, self::STATUS_ON_HOLD],
        self::STATUS_AT_CUSTOMS      => [self::STATUS_IN_TRANSIT, self::STATUS_ON_HOLD],
        self::STATUS_OUT_FOR_DELIVERY => [self::STATUS_DELIVERED, self::STATUS_FAILED_DELIVERY],
        self::STATUS_DELIVERED       => [], // Terminal
        self::STATUS_FAILED_DELIVERY => [self::STATUS_OUT_FOR_DELIVERY, self::STATUS_RETURNED, self::STATUS_ON_HOLD],
        self::STATUS_RETURNED        => [], // Terminal
        self::STATUS_CANCELLED       => [], // Terminal
        self::STATUS_ON_HOLD         => [self::STATUS_IN_TRANSIT, self::STATUS_CANCELLED],
    ];

    protected $fillable = [
        'tracking_number', 'reference_number', 'carrier_id', 'customer_id', 'created_by',
        'origin_location_id', 'destination_location_id', 'current_location_id',
        'status', 'service_type', 'transport_mode',
        'weight_kg', 'volume_cbm', 'packages_count',
        'shipped_at', 'estimated_arrival', 'actual_arrival', 'eta_delay_days',
        'declared_value', 'declared_currency', 'insurance_required',
        'notes', 'special_instructions', 'incoterm',
    ];

    protected $casts = [
        'shipped_at' => 'datetime',
        'estimated_arrival' => 'datetime',
        'actual_arrival' => 'datetime',
        'weight_kg' => 'float',
        'volume_cbm' => 'float',
        'declared_value' => 'float',
        'insurance_required' => 'boolean',
        'eta_delay_days' => 'integer',
        'packages_count' => 'integer',
    ];

    public function carrier(): BelongsTo
    {
        return $this->belongsTo(Carrier::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function originLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'origin_location_id');
    }

    public function destinationLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    public function currentLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'current_location_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents(): HasMany
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('occurred_at', 'desc');
    }

    public function exceptions(): HasMany
    {
        return $this->hasMany(ShipmentException::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function canTransitionTo(string $newStatus): bool
    {
        $allowedTransitions = self::STATUS_TRANSITIONS[$this->status] ?? [];
        return in_array($newStatus, $allowedTransitions);
    }

    public function isTerminalStatus(): bool
    {
        return empty(self::STATUS_TRANSITIONS[$this->status] ?? []);
    }

    public function isDelayed(): bool
    {
        return $this->eta_delay_days > 0;
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match($this->status) {
            'draft'            => 'gray',
            'pending'          => 'yellow',
            'picked_up'        => 'blue',
            'in_transit'       => 'indigo',
            'at_customs'       => 'purple',
            'out_for_delivery' => 'orange',
            'delivered'        => 'green',
            'failed_delivery'  => 'red',
            'returned'         => 'pink',
            'cancelled'        => 'red',
            'on_hold'          => 'yellow',
            default            => 'gray',
        };
    }

    public function getProgressPercentageAttribute(): int
    {
        return match($this->status) {
            'draft'            => 0,
            'pending'          => 10,
            'picked_up'        => 25,
            'in_transit'       => 50,
            'at_customs'       => 60,
            'out_for_delivery' => 80,
            'delivered'        => 100,
            'failed_delivery'  => 85,
            'returned'         => 100,
            'cancelled'        => 0,
            'on_hold'          => 50,
            default            => 0,
        };
    }

    public static function generateTrackingNumber(string $carrierCode = 'CT'): string
    {
        $prefix = strtoupper($carrierCode);
        $timestamp = now()->format('ymd');
        $random = strtoupper(substr(md5(uniqid()), 0, 6));
        return "{$prefix}{$timestamp}{$random}";
    }
}
