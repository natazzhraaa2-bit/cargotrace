@extends('layouts.app')
@section('title', 'Users')
@section('page-header')
<div class="mb-5 flex flex-wrap justify-between items-center gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#24212A]">Users</h1>
        <p class="text-sm text-slate-500 mt-0.5">Manage administrator, operator, and customer accounts.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="px-4 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white rounded-xl text-sm font-semibold shadow-sm transition">+ New User</a>
</div>
@endsection
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] overflow-hidden">
    <div class="p-4 border-b border-[#FCE8ED]">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search users..." class="px-3.5 py-2 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-xs w-64">
            <button class="px-4 py-2 bg-[#A30D2D] text-white rounded-xl text-xs font-semibold">Search</button>
        </form>
    </div>
    <table class="min-w-full divide-y divide-[#FCE8ED] text-sm">
        <thead class="bg-[#FFF9F5]">
            <tr class="text-xs font-bold text-slate-500 uppercase">
                <th class="px-5 py-3.5 text-left">Name</th>
                <th class="px-5 py-3.5 text-left">Email</th>
                <th class="px-5 py-3.5 text-left">Role</th>
                <th class="px-5 py-3.5 text-left">Status</th>
                <th class="px-5 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($users as $u)
            <tr class="hover:bg-[#FFF9F5] transition">
                <td class="px-5 py-3.5 font-semibold text-[#24212A]">{{ $u->name }}</td>
                <td class="px-5 py-3.5 text-slate-600">{{ $u->email }}</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase bg-[#FCE8ED] text-[#A30D2D]">{{ $u->role }}</span></td>
                <td class="px-5 py-3.5 text-xs font-bold {{ $u->is_active ? 'text-emerald-600' : 'text-slate-400' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</td>
                <td class="px-5 py-3.5 text-right space-x-2.5 text-xs font-semibold">
                    <a href="{{ route('admin.users.edit', $u) }}" class="text-[#A30D2D] hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}" class="inline">
                        @csrf @method('PATCH')
                        <button class="text-slate-500 hover:text-[#24212A]">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-5 py-3.5 border-t border-[#FCE8ED]">{{ $users->links() }}</div>
</div>
@endsection
