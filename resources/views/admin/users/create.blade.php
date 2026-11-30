@extends('layouts.app')
@section('title', 'Create User')
@section('page-title', 'Create User')
@section('content')
<div class="max-w-xl bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Name *</label><input type="text" name="name" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Email *</label><input type="email" name="email" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Password *</label><input type="password" name="password" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Role *</label>
            <select name="role" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm">
                <option value="customer">Customer</option><option value="operator">Operator</option><option value="admin">Admin</option>
            </select>
        </div>
        <div><label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Company</label><input type="text" name="company" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm"></div>
        <div class="flex justify-end gap-2"><a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 border border-[#FCE8ED] rounded-xl text-sm font-semibold text-slate-600">Cancel</a><button class="px-5 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-sm font-semibold shadow-sm">Create User</button></div>
    </form>
</div>
@endsection
