<!DOCTYPE html>
<html lang="en" class="h-full bg-[#FFF9F5]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track {{ $shipment->tracking_number }} — CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; color: #24212A; }</style>
</head>
<body class="min-h-full">
<header class="bg-white border-b border-[#FCE8ED]">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#A30D2D] to-[#700D24] flex items-center justify-center text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <span class="font-extrabold text-lg text-[#24212A]">CargoTrace</span>
        </a>
        <div class="flex items-center space-x-3">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-600 hover:text-[#A30D2D]">Home</a>
            @auth
                <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white text-xs font-semibold rounded-xl">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white text-xs font-semibold rounded-xl">Sign In</a>
            @endauth
        </div>
    </div>
</header>

<div class="max-w-6xl mx-auto p-6 space-y-6">
    <!-- Top Search Bar -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-4 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-[#24212A] font-mono">{{ $shipment->tracking_number }}</h1>
            <p class="text-xs text-slate-500">{{ $shipment->carrier->name }} &bull; {{ $shipment->originLocation->full_name }} &rarr; {{ $shipment->destinationLocation->full_name }}</p>
        </div>
        <form onsubmit="event.preventDefault(); const tn = document.getElementById('tn-top').value.trim(); if(tn) window.location.href='/track/' + encodeURIComponent(tn);" class="flex items-center gap-2 w-full sm:w-auto">
            <input id="tn-top" type="text" value="{{ $shipment->tracking_number }}" placeholder="Search shipment number..." required class="flex-1 sm:w-64 px-3.5 py-2 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
            <button type="submit" class="px-4 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white text-xs font-semibold rounded-xl shadow-sm transition">Search</button>
        </form>
    </div>

    <!-- Map + Shipment Details -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-4">
            <x-route-map
                mapId="publicMap"
                heightClass="h-96"
                :points="$routePoints"
                :hasCurrentLocation="(bool) ($shipment->currentLocation && $shipment->currentLocation->latitude !== null)"
            />
        </div>
        <div class="lg:col-span-4 bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-[#24212A]">Shipment Details</h2>
                <x-status-badge :status="$shipment->status" />
            </div>

            <div class="text-sm space-y-3">
                <div class="p-3 rounded-xl bg-[#FFF9F5] border border-[#FCE8ED]">
                    <span class="text-[11px] font-bold uppercase text-[#A30D2D] block">Origin (Sender)</span>
                    <strong class="text-[#24212A]">{{ $shipment->carrier->name }}</strong>
                    <p class="text-xs text-slate-600 mt-0.5">{{ $shipment->originLocation->full_name }}</p>
                </div>

                <div class="p-3 rounded-xl bg-[#FFF9F5] border border-[#FCE8ED]">
                    <span class="text-[11px] font-bold uppercase text-amber-700 block">Current Location</span>
                    @if($shipment->currentLocation && $shipment->currentLocation->latitude !== null)
                        <strong class="text-[#24212A]">{{ $shipment->currentLocation->full_name }}</strong>
                        <p class="text-xs text-slate-500 mt-0.5">Last updated: {{ ($events->first()?->occurred_at ?? $shipment->updated_at)->format('d M Y, H:i') }}</p>
                    @else
                        <p class="text-xs text-slate-500">Current location has not been updated yet.</p>
                    @endif
                </div>

                <div class="p-3 rounded-xl bg-[#FFF9F5] border border-[#FCE8ED]">
                    <span class="text-[11px] font-bold uppercase text-emerald-700 block">Destination (Recipient)</span>
                    <strong class="text-[#24212A]">{{ $shipment->customer->name ?? 'Recipient' }}</strong>
                    <p class="text-xs text-slate-600 mt-0.5">{{ $shipment->destinationLocation->full_name }}</p>
                </div>

                <div class="pt-1 flex justify-between text-xs text-slate-500">
                    <span>Estimated Arrival</span>
                    <strong class="text-[#24212A]">{{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y') : '-' }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
        <h2 class="text-base font-bold text-[#24212A] mb-4">Shipment Timeline</h2>
        <div class="space-y-4 border-l-2 border-[#FCE8ED] pl-5 ml-2">
            @foreach($events as $event)
            <div class="relative">
                <span class="absolute -left-[27px] top-1 w-3 h-3 rounded-full {{ $loop->first ? 'bg-[#A30D2D] ring-4 ring-[#FCE8ED]' : 'bg-rose-300' }}"></span>
                <div class="text-xs text-slate-400">{{ $event->occurred_at->format('d M Y, H:i') }} &bull; {{ $event->location->name ?? 'In Transit' }}</div>
                <div class="font-extrabold text-[#A30D2D] uppercase text-xs">{{ str_replace('_', ' ', $event->status) }}</div>
                <div class="text-sm text-[#24212A]">{{ $event->description }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@stack('scripts')
</body>
</html>
