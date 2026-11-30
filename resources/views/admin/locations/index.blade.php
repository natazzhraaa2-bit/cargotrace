@extends('layouts.app')
@section('title', 'Locations')
@section('page-header')
<div class="mb-5 flex flex-wrap justify-between items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#24212A]">Locations</h1>
        <p class="text-sm text-slate-500 mt-0.5">Ports, airports, warehouses, and distribution hubs.</p>
    </div>
    <a href="{{ route('admin.locations.create') }}" class="px-4 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-sm font-semibold shadow-sm transition">+ New Location</a>
</div>
@endsection
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] overflow-hidden">
    <table class="min-w-full divide-y divide-[#FCE8ED] text-sm">
        <thead class="bg-[#FFF9F5]">
            <tr class="text-xs font-bold text-slate-500 uppercase">
                <th class="px-5 py-3.5 text-left">Code</th>
                <th class="px-5 py-3.5 text-left">Name</th>
                <th class="px-5 py-3.5 text-left">Type</th>
                <th class="px-5 py-3.5 text-left">Country</th>
                <th class="px-5 py-3.5 text-left">Coordinates</th>
                <th class="px-5 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($locations as $loc)
            <tr class="hover:bg-[#FFF9F5] transition">
                <td class="px-5 py-3.5 font-mono font-bold text-[#A30D2D]">{{ $loc->code }}</td>
                <td class="px-5 py-3.5 font-semibold text-[#24212A]">{{ $loc->name }}</td>
                <td class="px-5 py-3.5 uppercase text-xs font-semibold text-slate-600">{{ $loc->type }}</td>
                <td class="px-5 py-3.5 text-[#24212A]">{{ $loc->country }} ({{ $loc->country_code }})</td>
                <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $loc->latitude }}, {{ $loc->longitude }}</td>
                <td class="px-5 py-3.5 text-right text-xs font-semibold">
                    <a href="{{ route('admin.locations.edit', $loc) }}" class="text-[#A30D2D] hover:underline">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-5 py-3.5 border-t border-[#FCE8ED]">{{ $locations->links() }}</div>
</div>
@endsection
