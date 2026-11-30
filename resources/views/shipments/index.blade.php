@extends('layouts.app')

@section('title', 'Shipments')

@section('page-header')
<div class="mb-5 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#24212A]">Shipments</h1>
        <p class="text-sm text-slate-500 mt-0.5">Manage and monitor all global shipments.</p>
    </div>
    @if(auth()->user()->hasRole(['admin', 'operator']))
    <a href="{{ route('shipments.create') }}" class="px-4 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white text-sm font-semibold rounded-xl shadow-sm transition">+ Add Shipment</a>
    @endif
</div>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] overflow-hidden">
    <div class="p-4 border-b border-[#FCE8ED]">
        <form method="GET" action="{{ route('shipments.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search shipment, ref, or customer..." class="flex-1 min-w-[200px] px-3.5 py-2 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
            <select name="status" class="px-3 py-2 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-xs">
                <option value="">All Status</option>
                @foreach(array_keys(\App\Models\Shipment::STATUS_TRANSITIONS) as $st)
                    <option value="{{ $st }}" {{ ($filters['status'] ?? '') === $st ? 'selected' : '' }}>{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
                @endforeach
            </select>
            <select name="carrier_id" class="px-3 py-2 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-xs">
                <option value="">All Carriers</option>
                @foreach($carriers as $carrier)
                    <option value="{{ $carrier->id }}" {{ ($filters['carrier_id'] ?? '') == $carrier->id ? 'selected' : '' }}>{{ $carrier->name }}</option>
                @endforeach
            </select>
            <select name="transport_mode" class="px-3 py-2 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-xs">
                <option value="">All Modes</option>
                @foreach(['air','sea','land','multimodal'] as $m)
                    <option value="{{ $m }}" {{ ($filters['transport_mode'] ?? '') === $m ? 'selected' : '' }}>{{ strtoupper($m) }}</option>
                @endforeach
            </select>
            <label class="flex items-center space-x-1.5 text-xs text-slate-600 px-2">
                <input type="checkbox" name="is_delayed" value="1" {{ !empty($filters['is_delayed']) ? 'checked' : '' }} class="rounded border-slate-300 text-[#A30D2D]">
                <span>Delayed Only</span>
            </label>
            <button type="submit" class="px-4 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-xs font-semibold transition">Filter</button>
            <a href="{{ route('shipments.index') }}" class="px-3 py-2 text-xs text-slate-500 hover:text-[#A30D2D]">Reset</a>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-[#FCE8ED] text-sm">
            <thead class="bg-[#FFF9F5]">
                <tr class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <th class="px-5 py-3.5 text-left">Shipment No</th>
                    <th class="px-5 py-3.5 text-left">Customer</th>
                    <th class="px-5 py-3.5 text-left">Carrier</th>
                    <th class="px-5 py-3.5 text-left">Origin &rarr; Destination</th>
                    <th class="px-5 py-3.5 text-left">ETA</th>
                    <th class="px-5 py-3.5 text-left">Status</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($shipments as $shipment)
                <tr class="hover:bg-[#FFF9F5] transition">
                    <td class="px-5 py-3.5 font-mono font-bold text-[#A30D2D]">
                        <a href="{{ route('shipments.show', $shipment) }}" class="hover:underline">{{ $shipment->tracking_number }}</a>
                        @if($shipment->reference_number)
                            <div class="text-[11px] text-slate-400 font-sans font-normal">{{ $shipment->reference_number }}</div>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-[#24212A] font-medium">{{ $shipment->customer->name ?? '-' }}</td>
                    <td class="px-5 py-3.5">
                        <div class="text-[#24212A] font-medium">{{ $shipment->carrier->name ?? '-' }}</div>
                        <div class="text-[11px] text-slate-400 uppercase">{{ $shipment->transport_mode }} &bull; {{ $shipment->service_type }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-slate-600">
                        {{ $shipment->originLocation->city ?? $shipment->originLocation->code ?? '?' }} &rarr; {{ $shipment->destinationLocation->city ?? $shipment->destinationLocation->code ?? '?' }}
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="text-[#24212A]">{{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y') : '-' }}</div>
                        @if($shipment->eta_delay_days > 0)
                            <span class="text-[11px] text-[#A30D2D] font-bold">+{{ $shipment->eta_delay_days }}d delay</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5">
                        <x-status-badge :status="$shipment->status" />
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2.5 text-xs font-semibold">
                        <a href="{{ route('shipments.show', $shipment) }}" class="text-[#A30D2D] hover:underline">View</a>
                        <a href="{{ route('shipments.map', $shipment) }}" class="text-slate-600 hover:text-[#A30D2D]">Map</a>
                        @if(auth()->user()->hasRole(['admin', 'operator']))
                        <a href="{{ route('shipments.edit', $shipment) }}" class="text-slate-500 hover:text-[#24212A]">Edit</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">No shipments match your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3.5 border-t border-[#FCE8ED]">
        {{ $shipments->withQueryString()->links() }}
    </div>
</div>
@endsection
