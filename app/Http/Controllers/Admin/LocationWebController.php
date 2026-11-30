<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\AuditLog;
use App\Services\ExternalApiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationWebController extends Controller
{
    public function __construct(private ExternalApiService $externalApiService) {}

    public function index()
    {
        $locations = Location::orderBy('country')->orderBy('name')->paginate(20);
        return view('admin.locations.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'code'         => 'required|string|max:20|unique:locations,code',
            'type'         => 'required|in:port,airport,warehouse,distribution_center,city,other',
            'city'         => 'nullable|string|max:100',
            'country'      => 'required|string|max:100',
            'country_code' => 'required|string|max:3',
            'latitude'     => 'nullable|numeric|between:-90,90',
            'longitude'    => 'nullable|numeric|between:-180,180',
            'timezone'     => 'nullable|string|max:50',
        ]);

        if (empty($validated['latitude']) || empty($validated['longitude'])) {
            $geo = $this->externalApiService->geocodeLocation("{$validated['name']}, {$validated['country']}");
            if ($geo) {
                $validated['latitude'] = $geo['lat'];
                $validated['longitude'] = $geo['lng'];
            }
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        $location = Location::create($validated);
        AuditLog::log('create', $location);

        return redirect()->route('admin.locations.index')->with('success', 'Location created successfully.');
    }

    public function edit(Location $location)
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'code'         => ['required', 'string', 'max:20', Rule::unique('locations')->ignore($location->id)],
            'type'         => 'required|in:port,airport,warehouse,distribution_center,city,other',
            'city'         => 'nullable|string|max:100',
            'country'      => 'required|string|max:100',
            'country_code' => 'required|string|max:3',
            'latitude'     => 'nullable|numeric|between:-90,90',
            'longitude'    => 'nullable|numeric|between:-180,180',
            'timezone'     => 'nullable|string|max:50',
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $location->update($validated);
        AuditLog::log('update', $location);

        return redirect()->route('admin.locations.index')->with('success', 'Location updated successfully.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return redirect()->route('admin.locations.index')->with('success', 'Location deleted.');
    }
}
