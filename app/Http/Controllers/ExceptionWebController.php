<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\Location;
use App\Services\ExceptionService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ExceptionWebController extends Controller
{
    public function __construct(private ExceptionService $exceptionService) {}

    public function index(Request $request): View
    {
        $exceptions = $this->exceptionService->getOpenExceptions($request->only(['severity', 'type']));
        return view('exceptions.index', compact('exceptions'));
    }

    public function create(Shipment $shipment): View
    {
        $locations = Location::where('is_active', true)->orderBy('name')->get();
        return view('exceptions.create', compact('shipment', 'locations'));
    }

    public function store(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'type'                   => 'required|in:delay,damage,lost,customs_hold,address_issue,weather,mechanical,documentation,payment,other',
            'severity'               => 'required|in:low,medium,high,critical',
            'title'                  => 'required|string|max:255',
            'description'            => 'required|string',
            'delay_days'             => 'nullable|integer|min:0',
            'location_id'            => 'nullable|exists:locations,id',
            'occurred_at'            => 'nullable|date',
            'expected_resolution_at' => 'nullable|date',
        ]);

        $this->exceptionService->reportException($shipment, $validated);
        return redirect()->route('shipments.show', $shipment)->with('success', 'Exception reported successfully.');
    }

    public function resolve(Request $request, ShipmentException $exception): RedirectResponse
    {
        $validated = $request->validate([
            'resolution_notes' => 'required|string|max:2000',
        ]);

        $this->exceptionService->resolveException($exception, $validated);
        return back()->with('success', 'Exception marked as resolved.');
    }
}
