@extends('layouts.app')

@section('title', 'Edit Shipment')
@section('page-title', 'Edit Shipment: ' . $shipment->tracking_number)

@section('content')
<div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-rose-100/80 p-6">
    <form method="POST" action="{{ route('shipments.update', $shipment) }}" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Carrier</label>
                <select name="carrier_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach($carriers as $c)
                        <option value="{{ $c->id }}" {{ $shipment->carrier_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Transport Mode</label>
                <select name="transport_mode" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach(['sea','air','land','multimodal'] as $m)
                        <option value="{{ $m }}" {{ $shipment->transport_mode === $m ? 'selected' : '' }}>{{ strtoupper($m) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Reference Number</label>
                <input type="text" name="reference_number" value="{{ old('reference_number', $shipment->reference_number) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Weight (kg)</label>
                <input type="number" step="0.001" name="weight_kg" value="{{ old('weight_kg', $shipment->weight_kg) }}" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Notes</label>
            <textarea name="notes" rows="3" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">{{ old('notes', $shipment->notes) }}</textarea>
        </div>
        <div class="flex justify-end space-x-3 pt-2">
            <a href="{{ route('shipments.show', $shipment) }}" class="px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600">Cancel</a>
            <button type="submit" class="px-5 py-2.5 bg-[#9E112B] hover:bg-[#7F0D22] text-white text-sm font-semibold rounded-xl shadow-sm">Save Changes</button>
        </div>
    </form>
</div>
@endsection
