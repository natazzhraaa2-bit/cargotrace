<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Services\ExternalApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function __construct(private ExternalApiService $externalApiService) {}

    public function index(Request $request): JsonResponse
    {
        $query = Location::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%")
                  ->orWhere('city', 'like', "%{$request->search}%")
                  ->orWhere('country', 'like', "%{$request->search}%");
            });
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->country) {
            $query->where('country_code', $request->country);
        }

        if ($request->has('active')) {
            $query->where('is_active', true);
        }

        $locations = $query->orderBy('name')->paginate($request->input('per_page', 20));

        return response()->json([
            'data'       => $locations->items(),
            'pagination' => [
                'total'        => $locations->total(),
                'current_page' => $locations->currentPage(),
                'last_page'    => $locations->lastPage(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorize('adminOrOperator');

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'code'         => 'required|string|max:20|unique:locations,code',
            'type'         => 'required|in:port,airport,warehouse,distribution_center,city,other',
            'city'         => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:100',
            'country'      => 'required|string|max:100',
            'country_code' => 'required|string|max:3',
            'latitude'     => 'nullable|numeric|between:-90,90',
            'longitude'    => 'nullable|numeric|between:-180,180',
            'timezone'     => 'nullable|string|max:50',
            'is_active'    => 'boolean',
        ]);

        // Auto-geocode if no coordinates provided
        if (!isset($validated['latitude']) && !isset($validated['longitude'])) {
            $geocoded = $this->externalApiService->geocodeLocation(
                "{$validated['name']}, {$validated['country']}"
            );
            if ($geocoded) {
                $validated['latitude'] = $geocoded['lat'];
                $validated['longitude'] = $geocoded['lng'];
            }
        }

        $location = Location::create($validated);

        return response()->json([
            'message'  => 'Location created successfully.',
            'location' => $location,
        ], 201);
    }

    public function show(Location $location): JsonResponse
    {
        return response()->json(['location' => $location]);
    }

    public function update(Request $request, Location $location): JsonResponse
    {
        $this->authorize('adminOrOperator');

        $validated = $request->validate([
            'name'         => 'sometimes|string|max:255',
            'code'         => ['sometimes', 'string', 'max:20', Rule::unique('locations')->ignore($location->id)],
            'type'         => 'sometimes|in:port,airport,warehouse,distribution_center,city,other',
            'city'         => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:100',
            'country'      => 'sometimes|string|max:100',
            'country_code' => 'sometimes|string|max:3',
            'latitude'     => 'nullable|numeric|between:-90,90',
            'longitude'    => 'nullable|numeric|between:-180,180',
            'timezone'     => 'nullable|string|max:50',
            'is_active'    => 'boolean',
        ]);

        $location->update($validated);

        return response()->json([
            'message'  => 'Location updated successfully.',
            'location' => $location->fresh(),
        ]);
    }

    public function geocode(Request $request): JsonResponse
    {
        $request->validate(['query' => 'required|string|max:255']);

        $result = $this->externalApiService->geocodeLocation($request->query);

        if (!$result) {
            return response()->json([
                'message' => 'Geocoding failed or location not found.',
                'data'    => null,
            ], 422);
        }

        return response()->json([
            'data' => $result,
        ]);
    }
}
