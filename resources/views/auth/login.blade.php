<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; color: #24212A; }</style>
</head>
<body class="min-h-full bg-[#FFF9F5] flex items-center justify-center p-4 sm:p-6">
<div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl border border-[#FCE8ED] overflow-hidden grid grid-cols-1 md:grid-cols-12">

    <!-- Left Cherry Red Globe & Cargo Ship Artwork -->
    <div class="md:col-span-5 relative min-h-[260px] md:min-h-[540px] bg-[#700D24] overflow-hidden">
        <img src="{{ asset('images/login-globe-ship.jpg') }}" alt="Global Cargo Shipping" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-[#700D24]/70 via-transparent to-transparent"></div>
        <div class="absolute bottom-5 left-6 right-6 z-10 text-xs text-[#FCE8ED]">
            <a href="{{ route('track') }}" class="hover:text-white font-semibold underline">Public Shipment Tracking &rarr;</a>
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 mb-3">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#A30D2D] to-[#700D24] flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="text-lg font-extrabold text-[#24212A]">CargoTrace</span>
            </a>
            <h1 class="text-2xl font-extrabold text-[#24212A]">Welcome Back!</h1>
            <p class="text-xs text-slate-500 mt-1">Log in to your account to continue tracking shipments.</p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-xs">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-3 bg-[#FCE8ED] border border-rose-200 text-[#A30D2D] rounded-xl text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-3.5">
            @csrf
            <div class="relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Email Address" class="w-full pl-10 pr-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D]">
            </div>
            <div class="relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <input id="password" type="password" name="password" required placeholder="Password" class="w-full pl-10 pr-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D]">
            </div>
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center space-x-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#A30D2D] focus:ring-[#A30D2D]">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('track') }}" class="text-[#A30D2D] font-semibold hover:underline">Track Shipment?</a>
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white font-semibold rounded-xl shadow-md transition text-sm">
                Login
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-slate-100">
            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider text-center mb-2">Demo Accounts (password: password123)</p>
            <div class="grid grid-cols-3 gap-2 text-xs">
                <button type="button" onclick="fillDemo('admin@cargotrace.test')" class="px-3 py-2 bg-[#FCE8ED] text-[#A30D2D] font-semibold rounded-xl border border-rose-200 hover:bg-rose-200/60 transition">Admin</button>
                <button type="button" onclick="fillDemo('operator@cargotrace.test')" class="px-3 py-2 bg-[#FCE8ED] text-[#A30D2D] font-semibold rounded-xl border border-rose-200 hover:bg-rose-200/60 transition">Operator</button>
                <button type="button" onclick="fillDemo('customer@cargotrace.test')" class="px-3 py-2 bg-[#FCE8ED] text-[#A30D2D] font-semibold rounded-xl border border-rose-200 hover:bg-rose-200/60 transition">Customer</button>
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-slate-500">
            Don't have an account? <a href="{{ route('register') }}" class="text-[#A30D2D] font-bold hover:underline">Sign Up</a>
        </p>
    </div>
</div>
<script>
function fillDemo(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password123';
}
</script>
</body>
</html>
