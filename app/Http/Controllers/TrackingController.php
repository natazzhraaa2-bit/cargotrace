<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\Location;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __construct(private TrackingService $trackingService) {}

    public function publicSearch(): View
    {
        return view('tracking.search');
    }

    public function publicShow(string $trackingNumber)
    {
        $shipment = Shipment::where('tracking_number', trim($trackingNumber))
            ->with(['carrier', 'customer', 'originLocation', 'destinationLocation', 'currentLocation'])
            ->first();

        if (!$shipment) {
            return redirect()->route('track')->withErrors([
                'tracking_number' => "Shipment '{$trackingNumber}' was not found. Please check the tracking number.",
            ]);
        }

        $events = $this->trackingService->getTimeline($shipment);
        $routePoints = $this->trackingService->getRoutePoints($shipment);

        return view('tracking.public', compact('shipment', 'events', 'routePoints'));
    }

    public function create(Shipment $shipment): View
    {
        $locations = Location::where('is_active', true)->orderBy('name')->get();
        return view('tracking.create', compact('shipment', 'locations'));
    }

    public function store(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'status'        => 'required|in:draft,pending,picked_up,in_transit,at_customs,out_for_delivery,delivered,failed_delivery,returned,cancelled,on_hold',
            'description'   => 'required|string|max:500',
            'location_id'   => 'nullable|exists:locations,id',
            'occurred_at'   => 'required|date',
            'details'       => 'nullable|string|max:2000',
            'vessel_name'   => 'nullable|string|max:100',
            'flight_number' => 'nullable|string|max:20',
            'latitude'      => 'nullable|numeric|between:-90,90',
            'longitude'     => 'nullable|numeric|between:-180,180',
        ]);

        $this->trackingService->addEvent($shipment, array_merge($validated, [
            'created_by' => auth()->id(),
            'source'     => 'manual',
        ]));

        return redirect()->route('shipments.show', $shipment)->with('success', 'Tracking event added.');
    }
}
