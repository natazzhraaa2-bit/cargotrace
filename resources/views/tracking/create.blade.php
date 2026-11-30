@extends('layouts.app')

@section('title', 'Add Tracking Event')
@section('page-title', 'Add Tracking Event — ' . $shipment->tracking_number)

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-rose-100/80 p-6">
    <form method="POST" action="{{ route('tracking.store', $shipment) }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Status *</label>
                <select name="status" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach(array_keys(\App\Models\Shipment::STATUS_TRANSITIONS) as $st)
                        <option value="{{ $st }}" {{ $shipment->status === $st ? 'selected' : '' }}>{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Occurred At *</label>
                <input type="datetime-local" name="occurred_at" value="{{ now()->format('Y-m-d\TH:i') }}" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Location</label>
                <select name="location_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    <option value="">-- Select Location --</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Vessel / Flight</label>
                <input type="text" name="vessel_name" placeholder="Optional vessel name" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Latitude</label>
                <input type="number" step="0.000001" name="latitude" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Longitude</label>
                <input type="number" step="0.000001" name="longitude" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Description *</label>
            <input type="text" name="description" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
        </div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('shipments.show', $shipment) }}" class="px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600">Cancel</a>
            <button type="submit" class="px-5 py-2.5 bg-[#9E112B] hover:bg-[#7F0D22] text-white text-sm font-semibold rounded-xl shadow-sm">Add Event</button>
        </div>
    </form>
</div>
@endsection
