<?php

namespace App\Http\Requests\Shipment;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $shipment = $this->route('shipment');
        return $this->user()->hasRole(['admin', 'operator']);
    }

    public function rules(): array
    {
        return [
            'carrier_id'              => 'sometimes|exists:carriers,id',
            'customer_id'             => 'sometimes|exists:users,id',
            'origin_location_id'      => 'sometimes|exists:locations,id',
            'destination_location_id' => 'sometimes|exists:locations,id',
            'service_type'            => 'sometimes|in:standard,express,economy,overnight',
            'transport_mode'          => 'sometimes|in:air,sea,land,multimodal',
            'reference_number'        => 'nullable|string|max:100',
            'weight_kg'               => 'nullable|numeric|min:0.001',
            'volume_cbm'              => 'nullable|numeric|min:0.0001',
            'packages_count'          => 'integer|min:1',
            'shipped_at'              => 'nullable|date',
            'estimated_arrival'       => 'nullable|date',
            'declared_value'          => 'nullable|numeric|min:0',
            'declared_currency'       => 'nullable|string|size:3',
            'insurance_required'      => 'boolean',
            'notes'                   => 'nullable|string|max:2000',
            'special_instructions'    => 'nullable|string|max:2000',
            'incoterm'                => 'nullable|string|max:10',
        ];
    }
}
