<?php

namespace App\Http\Requests\Shipment;

use Illuminate\Foundation\Http\FormRequest;

class AddTrackingEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole(['admin', 'operator']);
    }

    public function rules(): array
    {
        return [
            'status'        => 'required|in:draft,pending,picked_up,in_transit,at_customs,out_for_delivery,delivered,failed_delivery,returned,cancelled,on_hold',
            'description'   => 'required|string|max:500',
            'location_id'   => 'nullable|exists:locations,id',
            'occurred_at'   => 'required|date',
            'details'       => 'nullable|string|max:2000',
            'event_code'    => 'nullable|string|max:30',
            'vessel_name'   => 'nullable|string|max:100',
            'flight_number' => 'nullable|string|max:20',
            'vehicle_plate' => 'nullable|string|max:20',
            'latitude'      => 'nullable|numeric|between:-90,90',
            'longitude'     => 'nullable|numeric|between:-180,180',
        ];
    }
}
