<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarrierController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Carrier::query();

        if ($request->has('active')) {
            $query->where('is_active', true);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
            });
        }

        $carriers = $query->orderBy('name')->paginate($request->input('per_page', 20));

        return response()->json([
            'data'       => $carriers->items(),
            'pagination' => [
                'total'        => $carriers->total(),
                'current_page' => $carriers->currentPage(),
                'last_page'    => $carriers->lastPage(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'name'                   => 'required|string|max:255',
            'code'                   => 'required|string|max:20|unique:carriers,code',
            'type'                   => 'required|in:air,sea,land,multimodal',
            'website'                => 'nullable|url',
            'tracking_url_template'  => 'nullable|string',
            'api_endpoint'           => 'nullable|url',
            'api_key_env'            => 'nullable|string|max:100',
            'notes'                  => 'nullable|string',
            'is_active'              => 'boolean',
        ]);

        $carrier = Carrier::create($validated);

        return response()->json([
            'message' => 'Carrier created successfully.',
            'carrier' => $carrier,
        ], 201);
    }

    public function show(Carrier $carrier): JsonResponse
    {
        return response()->json(['carrier' => $carrier->load('shipments')]);
    }

    public function update(Request $request, Carrier $carrier): JsonResponse
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'name'                  => 'sometimes|string|max:255',
            'code'                  => ['sometimes', 'string', 'max:20', Rule::unique('carriers')->ignore($carrier->id)],
            'type'                  => 'sometimes|in:air,sea,land,multimodal',
            'website'               => 'nullable|url',
            'tracking_url_template' => 'nullable|string',
            'api_endpoint'          => 'nullable|url',
            'api_key_env'           => 'nullable|string|max:100',
            'notes'                 => 'nullable|string',
            'is_active'             => 'boolean',
        ]);

        $carrier->update($validated);

        return response()->json([
            'message' => 'Carrier updated successfully.',
            'carrier' => $carrier->fresh(),
        ]);
    }

    public function destroy(Carrier $carrier): JsonResponse
    {
        $this->authorize('admin');

        if ($carrier->shipments()->exists()) {
            return response()->json([
                'message' => 'Cannot delete carrier with associated shipments.',
            ], 422);
        }

        $carrier->delete();

        return response()->json(['message' => 'Carrier deleted successfully.']);
    }
}
