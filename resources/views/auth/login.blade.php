<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; color: #24212A; }</style>
</head>
<body class="min-h-full bg-gradient-to-br from-[#FFF9F5] via-[#FCE8ED]/60 to-[#FFF9F5] flex items-center justify-center p-4 sm:p-6">

<div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-[#FCE8ED] overflow-hidden">
    <!-- Subtle Cherry Red Top Accent -->
    <div class="h-1.5 bg-gradient-to-r from-[#700D24] via-[#A30D2D] to-[#D94664]"></div>

    <div class="p-8 sm:p-9">
        <!-- Brand Header -->
        <div class="text-center mb-7">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2.5 mb-4">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#A30D2D] to-[#700D24] flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div class="text-left">
                    <span class="text-lg font-extrabold tracking-tight text-[#24212A] block leading-none">CargoTrace</span>
                    <span class="text-[11px] text-slate-400 font-medium">Global Shipment Visibility</span>
                </div>
            </a>
            <h1 class="text-2xl font-extrabold text-[#24212A]">Welcome Back</h1>
            <p class="text-xs text-slate-500 mt-1">Sign in to manage &amp; track your shipments</p>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-xs">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 p-3 bg-[#FCE8ED] border border-rose-200 text-[#A30D2D] rounded-xl text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#24212A] mb-1.5">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="e.g. operator@cargotrace.test" class="w-full px-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D] transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#24212A] mb-1.5">Password</label>
                <input id="password" type="password" name="password" required placeholder="••••••••" class="w-full px-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D] transition">
            </div>

            <div class="flex items-center justify-between text-xs pt-0.5">
                <label class="flex items-center space-x-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#A30D2D] focus:ring-[#A30D2D]">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('track') }}" class="text-[#A30D2D] font-semibold hover:underline">Track Shipment?</a>
            </div>

            <button type="submit" class="w-full py-3 bg-[#A30D2D] hover:bg-[#700D24] text-white font-semibold rounded-xl shadow-md transition text-sm">
                Sign In
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-slate-500">
            Don't have an account? <a href="{{ route('register') }}" class="text-[#A30D2D] font-bold hover:underline">Sign Up</a>
        </p>

        <div class="mt-6 pt-4 border-t border-[#FCE8ED] text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-[#A30D2D] transition">
                &larr; Back to Home
            </a>
        </div>
    </div>
</div>

</body>
</html>
