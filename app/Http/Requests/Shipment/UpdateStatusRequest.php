<?php

namespace App\Http\Requests\Shipment;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Shipment;

class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole(['admin', 'operator']);
    }

    public function rules(): array
    {
        return [
            'status'      => 'required|in:' . implode(',', array_keys(Shipment::STATUS_TRANSITIONS)),
            'description' => 'nullable|string|max:500',
            'location_id' => 'nullable|exists:locations,id',
            'details'     => 'nullable|string|max:2000',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
        ];
    }
}
