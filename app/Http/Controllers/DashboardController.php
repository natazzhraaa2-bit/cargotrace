<?php

namespace App\Http\Controllers;

use App\Services\ShipmentService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private ShipmentService $shipmentService) {}

    public function index(): View
    {
        $stats = $this->shipmentService->getDashboardStats();
        $recentShipments = \App\Models\Shipment::with(['carrier', 'customer', 'originLocation', 'destinationLocation'])
            ->when(auth()->user()->isCustomer(), fn($q) => $q->where('customer_id', auth()->id()))
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentShipments'));
    }
}
