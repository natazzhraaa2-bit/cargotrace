@extends('layouts.app')

@section('title', 'Exceptions')

@section('page-header')
<div class="mb-5">
    <h1 class="text-2xl font-extrabold text-[#24212A]">Exceptions</h1>
    <p class="text-sm text-slate-500 mt-0.5">Manage shipment exceptions and operational alerts.</p>
</div>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-[#FCE8ED] text-sm">
            <thead class="bg-[#FFF9F5]">
                <tr class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                    <th class="px-5 py-3.5 text-left">Shipment No</th>
                    <th class="px-5 py-3.5 text-left">Type</th>
                    <th class="px-5 py-3.5 text-left">Severity</th>
                    <th class="px-5 py-3.5 text-left">Status</th>
                    <th class="px-5 py-3.5 text-left">Delay</th>
                    <th class="px-5 py-3.5 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($exceptions as $ex)
                <tr class="hover:bg-[#FFF9F5] transition">
                    <td class="px-5 py-3.5 font-mono font-bold text-[#A30D2D]">
                        <a href="{{ route('shipments.show', $ex->shipment) }}" class="hover:underline">{{ $ex->shipment->tracking_number }}</a>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="font-semibold text-[#24212A]">{{ $ex->title }}</div>
                        <div class="text-[11px] text-slate-400 uppercase">{{ str_replace('_', ' ', $ex->type) }}</div>
                    </td>
                    <td class="px-5 py-3.5"><x-severity-badge :severity="$ex->severity" /></td>
                    <td class="px-5 py-3.5 uppercase text-xs font-bold text-[#24212A]">{{ $ex->status }}</td>
                    <td class="px-5 py-3.5 font-semibold text-[#24212A]">{{ $ex->delay_days }}d</td>
                    <td class="px-5 py-3.5 text-right">
                        @if($ex->status !== 'resolved')
                        <form method="POST" action="{{ route('exceptions.resolve', $ex) }}" class="inline-flex gap-1.5">
                            @csrf @method('PATCH')
                            <input type="text" name="resolution_notes" placeholder="Resolution..." required class="px-2.5 py-1.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-xs">
                            <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold">Resolve</button>
                        </form>
                        @else
                        <span class="text-emerald-600 text-xs font-bold">Resolved</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">No open exceptions.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-3.5 border-t border-[#FCE8ED]">{{ $exceptions->links() }}</div>
</div>
@endsection
