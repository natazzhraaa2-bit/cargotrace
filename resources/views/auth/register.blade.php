<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; color: #24212A; }</style>
</head>
<body class="min-h-full bg-[#FFF9F5] flex items-center justify-center p-4 sm:p-6">
<div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl border border-[#FCE8ED] overflow-hidden grid grid-cols-1 md:grid-cols-12">

    <!-- Left Cherry Red Plane & Containers Artwork -->
    <div class="md:col-span-5 relative min-h-[260px] md:min-h-[540px] bg-[#700D24] overflow-hidden">
        <img src="{{ asset('images/register-plane-containers.jpg') }}" alt="Air and Container Freight" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-[#700D24]/60 via-transparent to-transparent"></div>
        <div class="absolute bottom-5 left-6 right-6 z-10 text-xs text-[#FCE8ED]">
            &copy; {{ date('Y') }} CargoTrace Platform
        </div>
    </div>

    <!-- Right Form Panel -->
    <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
        <div class="text-center mb-5">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 mb-3">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#A30D2D] to-[#700D24] flex items-center justify-center shadow-sm">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="text-lg font-extrabold text-[#24212A]">CargoTrace</span>
            </a>
            <h1 class="text-2xl font-extrabold text-[#24212A]">Create Account</h1>
            <p class="text-xs text-slate-500 mt-1">Join CargoTrace and get full access to our platform.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 bg-[#FCE8ED] border border-rose-200 text-[#A30D2D] rounded-xl text-xs">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-3">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Full Name" class="w-full px-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D]">
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email Address" class="w-full px-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D]">
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="company" value="{{ old('company') }}" placeholder="Company (optional)" class="w-full px-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D]">
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Phone (optional)" class="w-full px-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D]">
            </div>
            <input type="password" name="password" required placeholder="Password" class="w-full px-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D]">
            <input type="password" name="password_confirmation" required placeholder="Confirm Password" class="w-full px-4 py-2.5 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/25 focus:border-[#A30D2D]">
            <button type="submit" class="w-full py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white font-semibold rounded-xl shadow-md transition text-sm">
                Sign Up
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-slate-500">
            Already have an account? <a href="{{ route('login') }}" class="text-[#A30D2D] font-bold hover:underline">Login</a>
        </p>
    </div>
</div>
</body>
</html>
