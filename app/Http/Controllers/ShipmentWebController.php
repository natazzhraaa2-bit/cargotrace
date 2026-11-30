<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Carrier;
use App\Models\Location;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ShipmentWebController extends Controller
{
    public function __construct(
        private ShipmentService $shipmentService,
        private TrackingService $trackingService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'carrier_id', 'transport_mode', 'date_from', 'date_to', 'is_delayed', 'sort_by', 'sort_order']);
        $shipments = $this->shipmentService->getShipments($filters, 15);
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();

        return view('shipments.index', compact('shipments', 'filters', 'carriers'));
    }

    public function create(): View
    {
        $this->authorize('adminOrOperator');
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::where('is_active', true)->orderBy('name')->get();
        $customers = \App\Models\User::where('role', 'customer')->where('is_active', true)->orderBy('name')->get();

        return view('shipments.create', compact('carriers', 'locations', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('adminOrOperator');

        $validated = $request->validate([
            'carrier_id'              => 'required|exists:carriers,id',
            'customer_id'             => 'required|exists:users,id',
            'origin_location_id'      => 'required|exists:locations,id',
            'destination_location_id' => 'required|exists:locations,id|different:origin_location_id',
            'service_type'            => 'required|in:standard,express,economy,overnight',
            'transport_mode'          => 'required|in:air,sea,land,multimodal',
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
        ]);

        try {
            $shipment = $this->shipmentService->createShipment($validated, auth()->id());
            return redirect()->route('shipments.show', $shipment)->with('success', "Shipment {$shipment->tracking_number} created successfully!");
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Shipment $shipment): View
    {
        $this->authorizeShipmentAccess($shipment);
        $shipment->load(['carrier', 'customer', 'originLocation', 'destinationLocation', 'currentLocation', 'items', 'createdBy']);
        $trackingEvents = $this->trackingService->getTimeline($shipment);
        $routePoints = $this->trackingService->getRoutePoints($shipment);
        $openExceptions = $shipment->exceptions()->where('status', '!=', 'closed')->orderBy('severity')->get();

        return view('shipments.show', compact('shipment', 'trackingEvents', 'routePoints', 'openExceptions'));
    }

    public function edit(Shipment $shipment): View
    {
        $this->authorize('adminOrOperator');
        $carriers = Carrier::where('is_active', true)->orderBy('name')->get();
        $locations = Location::where('is_active', true)->orderBy('name')->get();
        $customers = \App\Models\User::where('role', 'customer')->orderBy('name')->get();

        return view('shipments.edit', compact('shipment', 'carriers', 'locations', 'customers'));
    }

    public function update(Request $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('adminOrOperator');
        $validated = $request->validate([
            'carrier_id'              => 'sometimes|exists:carriers,id',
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
            'notes'                   => 'nullable|string|max:2000',
            'incoterm'                => 'nullable|string|max:10',
        ]);

        $this->shipmentService->updateShipment($shipment, $validated);
        return redirect()->route('shipments.show', $shipment)->with('success', 'Shipment updated successfully!');
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        $this->authorize('admin');
        if ($shipment->status !== 'draft') {
            return back()->withErrors(['error' => 'Only draft shipments can be deleted.']);
        }
        $shipment->delete();
        return redirect()->route('shipments.index')->with('success', 'Shipment deleted.');
    }

    public function updateStatus(Request $request, Shipment $shipment): RedirectResponse
    {
        $this->authorize('adminOrOperator');
        $validated = $request->validate([
            'status'      => 'required|in:' . implode(',', array_keys(Shipment::STATUS_TRANSITIONS)),
            'description' => 'nullable|string|max:500',
            'location_id' => 'nullable|exists:locations,id',
        ]);

        try {
            $this->shipmentService->updateStatus($shipment, $validated['status'], $validated);
            return back()->with('success', "Status updated to: " . str_replace('_', ' ', $validated['status']));
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function map(Shipment $shipment): View
    {
        $this->authorizeShipmentAccess($shipment);
        $shipment->load(['carrier', 'originLocation', 'destinationLocation', 'currentLocation']);
        $routePoints = $this->trackingService->getRoutePoints($shipment);

        return view('shipments.map', compact('shipment', 'routePoints'));
    }

    private function authorizeShipmentAccess(Shipment $shipment): void
    {
        if (auth()->user()->isCustomer() && $shipment->customer_id !== auth()->id()) {
            abort(403);
        }
    }
}
