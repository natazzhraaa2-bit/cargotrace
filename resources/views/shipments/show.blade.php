@extends('layouts.app')

@section('title', $shipment->tracking_number)

@section('page-header')
<div class="mb-5 flex flex-wrap items-center justify-between gap-4">
    <div>
        <div class="flex items-center space-x-3">
            <h1 class="text-2xl font-extrabold font-mono text-[#24212A]">{{ $shipment->tracking_number }}</h1>
            <x-status-badge :status="$shipment->status" />
        </div>
        <p class="text-sm text-slate-500 mt-0.5">
            {{ $shipment->carrier->name }} &bull; <span class="uppercase">{{ $shipment->transport_mode }}</span> &bull; Customer: {{ $shipment->customer->name }}
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('shipments.map', $shipment) }}" class="px-3.5 py-2 bg-white border border-[#FCE8ED] text-[#24212A] hover:border-[#A30D2D] hover:text-[#A30D2D] rounded-xl text-xs font-semibold transition">Full Map</a>
        @if(auth()->user()->hasRole(['admin', 'operator']))
        <a href="{{ route('tracking.create', $shipment) }}" class="px-3.5 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-xs font-semibold shadow-sm transition">+ Tracking Event</a>
        <a href="{{ route('exceptions.create', $shipment) }}" class="px-3.5 py-2 bg-[#FCE8ED] text-[#A30D2D] hover:bg-rose-200 rounded-xl text-xs font-semibold transition">+ Report Exception</a>
        @endif
    </div>
</div>
@endsection

@section('content')
@php
    $etaEval = app(\App\Services\EtaService::class)->evaluateDelay($shipment);
    $allowedTransitions = \App\Models\Shipment::STATUS_TRANSITIONS[$shipment->status] ?? [];
@endphp

<div class="space-y-6">
    <!-- Map + Shipment Details Split -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-4 relative">
            <x-route-map
                mapId="shipmentMap"
                heightClass="h-80"
                :points="$routePoints"
                :hasCurrentLocation="(bool) ($shipment->currentLocation && $shipment->currentLocation->latitude !== null)"
            />
        </div>

        <div class="lg:col-span-4 bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6 flex flex-col justify-between space-y-4">
            <div class="space-y-4">
                <h2 class="text-base font-bold text-[#24212A]">Shipment Details</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex items-start space-x-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#A30D2D] mt-1.5 flex-shrink-0"></span>
                        <div>
                            <p class="text-xs text-slate-400">From (Origin)</p>
                            <p class="font-semibold text-[#24212A]">{{ $shipment->originLocation->full_name }}</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 mt-1.5 flex-shrink-0"></span>
                        <div>
                            <p class="text-xs text-slate-400">Current Location</p>
                            @if($shipment->currentLocation && $shipment->currentLocation->latitude !== null)
                                <p class="font-semibold text-[#24212A]">{{ $shipment->currentLocation->full_name }}</p>
                            @else
                                <p class="text-xs text-slate-500">Current location has not been updated yet.</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 mt-1.5 flex-shrink-0"></span>
                        <div>
                            <p class="text-xs text-slate-400">To (Destination)</p>
                            <p class="font-semibold text-[#24212A]">{{ $shipment->destinationLocation->full_name }}</p>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-[#FCE8ED]">
                        <p class="text-xs text-slate-400">ETA &amp; Delay Evaluation</p>
                        <p class="font-bold text-[#24212A]">{{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y, H:i') : 'Not calculated' }}</p>
                        <p class="text-xs mt-1 {{ $etaEval['is_delayed'] ? 'text-[#A30D2D] font-bold' : 'text-slate-500' }}">
                            Severity: {{ $etaEval['severity'] }} &bull; Threshold: {{ $etaEval['threshold_hours'] }}h
                        </p>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $etaEval['reason'] }}</p>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-xs text-slate-500 mb-1">
                    <span>Journey Progress</span>
                    <span class="font-bold text-[#A30D2D]">{{ $shipment->progress_percentage }}%</span>
                </div>
                <div class="w-full bg-[#FCE8ED] rounded-full h-2">
                    <div class="bg-[#A30D2D] h-2 rounded-full" style="width: {{ $shipment->progress_percentage }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Transition -->
    @if(auth()->user()->hasRole(['admin', 'operator']) && count($allowedTransitions) > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
        <h3 class="text-sm font-bold text-[#24212A] mb-3">Transition Shipment Status</h3>
        <form method="POST" action="{{ route('shipments.status', $shipment) }}" class="flex flex-wrap items-center gap-3">
            @csrf @method('PATCH')
            <select name="status" required class="px-3.5 py-2 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm">
                @foreach($allowedTransitions as $nextStatus)
                    <option value="{{ $nextStatus }}">{{ strtoupper(str_replace('_', ' ', $nextStatus)) }}</option>
                @endforeach
            </select>
            <input type="text" name="description" placeholder="Optional event description..." class="flex-1 min-w-[200px] px-3.5 py-2 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm">
            <button type="submit" class="px-5 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white text-sm font-semibold rounded-xl shadow-sm transition">Update Status</button>
        </form>
    </div>
    @endif

    <!-- Shipment Timeline -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
        <h3 class="text-base font-bold text-[#24212A] mb-4">Shipment Timeline</h3>
        <div class="space-y-4 border-l-2 border-[#FCE8ED] pl-5 ml-2">
            @forelse($trackingEvents as $event)
            <div class="relative">
                <span class="absolute -left-[27px] top-1 w-3 h-3 rounded-full {{ $loop->first ? 'bg-[#A30D2D] ring-4 ring-[#FCE8ED]' : 'bg-rose-300' }}"></span>
                <div class="text-xs text-slate-400">
                    {{ $event->occurred_at->format('d M Y, H:i') }}
                    @if($event->location) &bull; {{ $event->location->name }} @endif
                </div>
                <div class="text-xs font-extrabold uppercase text-[#A30D2D] mt-0.5">{{ str_replace('_', ' ', $event->status) }}</div>
                <div class="text-sm text-[#24212A]">{{ $event->description }}</div>
            </div>
            @empty
            <p class="text-sm text-slate-400">No tracking events recorded yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Exceptions -->
    @if($openExceptions->count() > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-rose-200 p-6">
        <h3 class="text-base font-bold text-[#A30D2D] mb-3">Active Exceptions</h3>
        <div class="space-y-3">
            @foreach($openExceptions as $ex)
            <div class="p-4 bg-[#FFF9F5] rounded-xl flex flex-wrap items-center justify-between gap-3 border border-[#FCE8ED]">
                <div>
                    <x-severity-badge :severity="$ex->severity" />
                    <span class="font-bold text-[#24212A] ml-2">{{ $ex->title }}</span>
                    <p class="text-sm text-slate-600 mt-1">{{ $ex->description }}</p>
                </div>
                @if(auth()->user()->hasRole(['admin', 'operator']) && $ex->status !== 'resolved')
                <form method="POST" action="{{ route('exceptions.resolve', $ex) }}" class="flex items-center gap-2">
                    @csrf @method('PATCH')
                    <input type="text" name="resolution_notes" placeholder="Resolution notes..." required class="px-3 py-1.5 bg-white border border-[#FCE8ED] rounded-xl text-xs">
                    <button type="submit" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold">Resolve</button>
                </form>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
