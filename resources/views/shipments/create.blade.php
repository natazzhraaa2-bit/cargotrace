@extends('layouts.app')

@section('title', 'Create Shipment')
@section('page-title', 'Create New Shipment')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-rose-100/80 p-6">
    <form method="POST" action="{{ route('shipments.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Carrier *</label>
                <select name="carrier_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach($carriers as $c)
                        <option value="{{ $c->id }}" {{ old('carrier_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Customer *</label>
                <select name="customer_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>{{ $cust->name }} ({{ $cust->email }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Origin Location *</label>
                <select name="origin_location_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('origin_location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }} ({{ $loc->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Destination Location *</label>
                <select name="destination_location_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('destination_location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }} ({{ $loc->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Transport Mode *</label>
                <select name="transport_mode" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach(['sea','air','land','multimodal'] as $m)<option value="{{ $m }}">{{ strtoupper($m) }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Service Type *</label>
                <select name="service_type" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach(['standard','express','economy','overnight'] as $st)<option value="{{ $st }}">{{ ucfirst($st) }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Reference Number</label>
                <input type="text" name="reference_number" value="{{ old('reference_number') }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Shipped At</label>
                <input type="datetime-local" name="shipped_at" value="{{ old('shipped_at') }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Weight (kg)</label>
                <input type="number" step="0.001" name="weight_kg" value="{{ old('weight_kg', 100) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Packages Count</label>
                <input type="number" name="packages_count" value="{{ old('packages_count', 1) }}" min="1" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Notes</label>
            <textarea name="notes" rows="3" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">{{ old('notes') }}</textarea>
        </div>
        <div class="flex justify-end space-x-3 pt-2">
            <a href="{{ route('shipments.index') }}" class="px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600">Cancel</a>
            <button type="submit" class="px-5 py-2.5 bg-[#9E112B] hover:bg-[#7F0D22] text-white text-sm font-semibold rounded-xl shadow-sm">Create Shipment</button>
        </div>
    </form>
</div>
@endsection
