@extends('layouts.app')
@section('title', 'Edit Carrier')
@section('page-title', 'Edit Carrier: ' . $carrier->name)
@section('content')
<div class="max-w-xl bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
    <form method="POST" action="{{ route('admin.carriers.update', $carrier) }}" class="space-y-4">
        @csrf @method('PUT')
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Name *</label><input type="text" name="name" value="{{ $carrier->name }}" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Code *</label><input type="text" name="code" value="{{ $carrier->code }}" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Type *</label>
            <select name="type" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm">
                @foreach(['sea','air','land','multimodal'] as $t)<option value="{{ $t }}" {{ $carrier->type === $t ? 'selected' : '' }}>{{ strtoupper($t) }}</option>@endforeach
            </select>
        </div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Website</label><input type="url" name="website" value="{{ $carrier->website }}" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div class="flex justify-end gap-2"><a href="{{ route('admin.carriers.index') }}" class="px-4 py-2.5 border border-[#FCE8ED] rounded-xl text-sm font-semibold text-slate-600">Cancel</a><button class="px-5 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-sm font-semibold shadow-sm">Save Changes</button></div>
    </form>
</div>
@endsection
