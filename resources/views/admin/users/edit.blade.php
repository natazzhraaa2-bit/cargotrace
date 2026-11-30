@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', 'Edit User: ' . $user->name)
@section('content')
<div class="max-w-xl bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
        @csrf @method('PUT')
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Name *</label><input type="text" name="name" value="{{ $user->name }}" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Email *</label><input type="email" name="email" value="{{ $user->email }}" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">New Password (leave blank to keep)</label><input type="password" name="password" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Role *</label>
            <select name="role" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm">
                @foreach(['customer','operator','admin'] as $r)<option value="{{ $r }}" {{ $user->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>@endforeach
            </select>
        </div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Company</label><input type="text" name="company" value="{{ $user->company }}" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div class="flex justify-end gap-2"><a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 border border-[#FCE8ED] rounded-xl text-sm font-semibold text-slate-600">Cancel</a><button class="px-5 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-sm font-semibold shadow-sm">Save Changes</button></div>
    </form>
</div>
@endsection
