@extends('layouts.app')
@section('title', 'Edit Location')
@section('page-title', 'Edit Location: ' . $location->name)
@section('content')
<div class="max-w-xl bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
    <form method="POST" action="{{ route('admin.locations.update', $location) }}" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Name *</label><input type="text" name="name" value="{{ $location->name }}" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Code *</label><input type="text" name="code" value="{{ $location->code }}" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Type *</label>
                <select name="type" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm">
                    @foreach(['port','airport','warehouse','distribution_center','city','other'] as $t)<option value="{{ $t }}" {{ $location->type === $t ? 'selected' : '' }}>{{ strtoupper($t) }}</option>@endforeach
                </select>
            </div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Country *</label><input type="text" name="country" value="{{ $location->country }}" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Country Code *</label><input type="text" name="country_code" value="{{ $location->country_code }}" maxlength="3" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">City</label><input type="text" name="city" value="{{ $location->city }}" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Latitude</label><input type="number" step="0.000001" name="latitude" value="{{ $location->latitude }}" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
            <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Longitude</label><input type="number" step="0.000001" name="longitude" value="{{ $location->longitude }}" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        </div>
        <div class="flex justify-end gap-2"><a href="{{ route('admin.locations.index') }}" class="px-4 py-2.5 border border-[#FCE8ED] rounded-xl text-sm font-semibold text-slate-600">Cancel</a><button class="px-5 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-sm font-semibold shadow-sm">Save Changes</button></div>
    </form>
</div>
@endsection
