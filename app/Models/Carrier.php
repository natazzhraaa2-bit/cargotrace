<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Carrier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'code', 'type', 'website', 'tracking_url_template',
        'api_endpoint', 'api_key_env', 'is_active', 'logo_path', 'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }

    public function getTrackingUrl(string $trackingNumber): ?string
    {
        if (!$this->tracking_url_template) return null;
        return str_replace('{tracking_number}', $trackingNumber, $this->tracking_url_template);
    }
}
