@extends('layouts.app')
@section('title', 'Create Location')
@section('page-title', 'Create Location')
@section('content')
<div class="max-w-xl bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
    <form method="POST" action="{{ route('admin.locations.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Name *</label><input type="text" name="name" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Code *</label><input type="text" name="code" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Type *</label>
                <select name="type" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm">
                    @foreach(['port','airport','warehouse','distribution_center','city','other'] as $t)<option value="{{ $t }}">{{ strtoupper($t) }}</option>@endforeach
                </select>
            </div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Country *</label><input type="text" name="country" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Country Code *</label><input type="text" name="country_code" maxlength="3" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">City</label><input type="text" name="city" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Latitude (auto-geocoded if empty)</label><input type="number" step="0.000001" name="latitude" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Longitude</label><input type="number" step="0.000001" name="longitude" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        </div>
        <div class="flex justify-end gap-2"><a href="{{ route('admin.locations.index') }}" class="px-4 py-2.5 border border-[#FCE8ED] rounded-xl text-sm font-semibold text-slate-600">Cancel</a><button class="px-5 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-sm font-semibold shadow-sm">Create Location</button></div>
    </form>
</div>
@endsection
