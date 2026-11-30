@extends('layouts.app')
@section('title', 'Carriers')
@section('page-header')
<div class="mb-5 flex flex-wrap justify-between items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#24212A]">Carriers</h1>
        <p class="text-sm text-slate-500 mt-0.5">Manage sea, air, land, and multimodal logistics carriers.</p>
    </div>
    <a href="{{ route('admin.carriers.create') }}" class="px-4 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-sm font-semibold shadow-sm transition">+ New Carrier</a>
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
                <th class="px-5 py-3.5 text-left">Shipments</th>
                <th class="px-5 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($carriers as $c)
            <tr class="hover:bg-[#FFF9F5] transition">
                <td class="px-5 py-3.5 font-mono font-bold text-[#A30D2D]">{{ $c->code }}</td>
                <td class="px-5 py-3.5 font-semibold text-[#24212A]">{{ $c->name }}</td>
                <td class="px-5 py-3.5 uppercase text-xs font-semibold text-slate-600">{{ $c->type }}</td>
                <td class="px-5 py-3.5 text-[#24212A]">{{ $c->shipments_count }}</td>
                <td class="px-5 py-3.5 text-right text-xs font-semibold">
                    <a href="{{ route('admin.carriers.edit', $c) }}" class="text-[#A30D2D] hover:underline">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-5 py-3.5 border-t border-[#FCE8ED]">{{ $carriers->links() }}</div>
</div>
@endsection
