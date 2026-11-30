<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id', 'description', 'hs_code', 'quantity', 'unit',
        'weight_kg', 'length_cm', 'width_cm', 'height_cm',
        'unit_value', 'currency', 'is_dangerous_goods', 'dangerous_goods_class',
        'is_fragile', 'requires_refrigeration', 'notes',
    ];

    protected $casts = [
        'weight_kg' => 'float',
        'length_cm' => 'float',
        'width_cm' => 'float',
        'height_cm' => 'float',
        'unit_value' => 'float',
        'is_dangerous_goods' => 'boolean',
        'is_fragile' => 'boolean',
        'requires_refrigeration' => 'boolean',
        'quantity' => 'integer',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function getVolumeAttribute(): ?float
    {
        if ($this->length_cm && $this->width_cm && $this->height_cm) {
            return ($this->length_cm * $this->width_cm * $this->height_cm) / 1000000; // m³
        }
        return null;
    }

    public function getTotalValueAttribute(): ?float
    {
        if ($this->unit_value !== null) {
            return $this->unit_value * $this->quantity;
        }
        return null;
    }
}
