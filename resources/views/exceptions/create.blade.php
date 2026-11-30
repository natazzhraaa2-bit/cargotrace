@extends('layouts.app')

@section('title', 'Report Exception')
@section('page-title', 'Report Exception — ' . $shipment->tracking_number)

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-rose-100/80 p-6">
    <form method="POST" action="{{ route('exceptions.store', $shipment) }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Type *</label>
                <select name="type" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach(['customs_hold','weather','delay','damage','lost','documentation','address_issue','mechanical','payment','other'] as $t)
                        <option value="{{ $t }}">{{ strtoupper(str_replace('_', ' ', $t)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Severity *</label>
                <select name="severity" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    @foreach(['low','medium','high','critical'] as $sev)
                        <option value="{{ $sev }}">{{ strtoupper($sev) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Location</label>
                <select name="location_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    <option value="">-- Optional --</option>
                    @foreach($locations as $loc)<option value="{{ $loc->id }}">{{ $loc->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Additional Delay (Days)</label>
                <input type="number" name="delay_days" value="0" min="0" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Title *</label>
            <input type="text" name="title" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 uppercase mb-1">Description *</label>
            <textarea name="description" rows="3" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm"></textarea>
        </div>
        <div class="flex justify-end space-x-3">
            <a href="{{ route('shipments.show', $shipment) }}" class="px-4 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600">Cancel</a>
            <button type="submit" class="px-5 py-2.5 bg-[#9E112B] hover:bg-[#7F0D22] text-white text-sm font-semibold rounded-xl shadow-sm">Report Exception</button>
        </div>
    </form>
</div>
@endsection
