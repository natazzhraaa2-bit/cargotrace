@extends('layouts.app')

@section('title', 'Map — ' . $shipment->tracking_number)
@section('page-title', 'Route Map: ' . $shipment->tracking_number)

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-5 space-y-4">
    <div class="flex items-center justify-between">
        <div class="text-sm text-slate-600">
            <strong>{{ $shipment->originLocation->full_name }}</strong> &rarr; <strong>{{ $shipment->destinationLocation->full_name }}</strong>
        </div>
        <a href="{{ route('shipments.show', $shipment) }}" class="text-sm font-semibold text-[#A30D2D] hover:underline">&larr; Back to Shipment</a>
    </div>
    <x-route-map mapId="fullMap" heightClass="h-[520px]" :points="$routePoints" />
</div>
@endsection
