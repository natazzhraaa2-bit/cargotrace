@extends('layouts.app')

@section('title', 'Profile')

@section('page-header')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-[#24212A]">Profile</h1>
    <p class="text-sm text-slate-500 mt-0.5">Manage your personal account details and security settings.</p>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Account Summary Card -->
    <div class="lg:col-span-4 bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6 flex flex-col items-center text-center">
        <div class="w-20 h-20 rounded-full bg-gradient-to-br from-[#A30D2D] to-[#700D24] text-white flex items-center justify-center text-2xl font-extrabold shadow-md">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>
        <h2 class="mt-4 text-lg font-extrabold text-[#24212A]">{{ $user->name }}</h2>
        <p class="text-xs text-slate-500">{{ $user->email }}</p>
        <span class="mt-2 px-3 py-1 rounded-full text-xs font-bold uppercase bg-[#FCE8ED] text-[#A30D2D]">{{ $user->role }}</span>
        <div class="w-full border-t border-[#FCE8ED] mt-6 pt-4 text-xs text-slate-500 space-y-1.5">
            <p>Company: <strong class="text-[#24212A]">{{ $user->company ?? '-' }}</strong></p>
            <p>Phone: <strong class="text-[#24212A]">{{ $user->phone ?? '-' }}</strong></p>
            <p>Last Login: <strong class="text-[#24212A]">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Now' }}</strong></p>
        </div>
    </div>

    <!-- Update Profile & Password Forms -->
    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
            <h3 class="text-base font-bold text-[#24212A] mb-4">Account Information</h3>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Company</label>
                        <input type="text" name="company" value="{{ old('company', $user->company) }}" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white text-sm font-semibold rounded-xl shadow-sm transition">Save Profile</button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
            <h3 class="text-base font-bold text-[#24212A] mb-4">Change Password</h3>
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Current Password *</label>
                    <input type="password" name="current_password" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">New Password *</label>
                        <input type="password" name="password" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase mb-1">Confirm New Password *</label>
                        <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 bg-[#24212A] hover:bg-black text-white text-sm font-semibold rounded-xl shadow-sm transition">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
