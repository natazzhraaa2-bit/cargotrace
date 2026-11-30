<?php

namespace App\Http\Requests\Shipment;

use Illuminate\Foundation\Http\FormRequest;

class CreateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole(['admin', 'operator']);
    }

    public function rules(): array
    {
        return [
            'carrier_id'              => 'required|exists:carriers,id',
            'customer_id'             => 'required|exists:users,id',
            'origin_location_id'      => 'required|exists:locations,id',
            'destination_location_id' => 'required|exists:locations,id|different:origin_location_id',
            'service_type'            => 'required|in:standard,express,economy,overnight',
            'transport_mode'          => 'required|in:air,sea,land,multimodal',
            'reference_number'        => 'nullable|string|max:100',
            'weight_kg'               => 'nullable|numeric|min:0.001|max:999999',
            'volume_cbm'              => 'nullable|numeric|min:0.0001|max:99999',
            'packages_count'          => 'integer|min:1|max:9999',
            'shipped_at'              => 'nullable|date',
            'estimated_arrival'       => 'nullable|date|after:shipped_at',
            'declared_value'          => 'nullable|numeric|min:0',
            'declared_currency'       => 'nullable|string|size:3',
            'insurance_required'      => 'boolean',
            'notes'                   => 'nullable|string|max:2000',
            'special_instructions'    => 'nullable|string|max:2000',
            'incoterm'                => 'nullable|string|max:10',
            'items'                   => 'nullable|array|min:0|max:50',
            'items.*.description'     => 'required_with:items|string|max:255',
            'items.*.quantity'        => 'required_with:items|integer|min:1',
            'items.*.unit'            => 'nullable|string|max:20',
            'items.*.weight_kg'       => 'nullable|numeric|min:0',
            'items.*.unit_value'      => 'nullable|numeric|min:0',
            'items.*.currency'        => 'nullable|string|size:3',
            'items.*.hs_code'         => 'nullable|string|max:20',
            'items.*.is_dangerous_goods' => 'boolean',
            'items.*.is_fragile'      => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'destination_location_id.different' => 'Origin and destination must be different locations.',
            'estimated_arrival.after'            => 'Estimated arrival must be after shipped date.',
        ];
    }
}
