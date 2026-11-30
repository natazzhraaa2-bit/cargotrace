<!DOCTYPE html>
<html lang="en" class="h-full bg-[#FFF9F5]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Shipment — CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; color: #24212A; }</style>
</head>
<body class="min-h-full flex flex-col">
<header class="bg-white border-b border-[#FCE8ED]">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#A30D2D] to-[#700D24] flex items-center justify-center text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <span class="font-extrabold text-lg text-[#24212A]">CargoTrace</span>
        </a>
        <div class="flex items-center space-x-3">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-600 hover:text-[#A30D2D]">Home</a>
            @auth
                <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white text-xs font-semibold rounded-xl">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white text-xs font-semibold rounded-xl">Sign In</a>
            @endauth
        </div>
    </div>
</header>
<main class="flex-1 flex items-center justify-center p-6">
    <div class="w-full max-w-xl bg-white rounded-3xl shadow-xl border border-[#FCE8ED] p-8">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-[#FCE8ED] text-[#A30D2D] mb-3">Real-Time Tracking</span>
        <h1 class="text-2xl font-extrabold text-[#24212A] mb-1">Track your shipment in real-time</h1>
        <p class="text-sm text-slate-500 mb-6">Enter your tracking number (e.g. <code class="bg-[#FCE8ED] text-[#A30D2D] px-2 py-0.5 rounded font-semibold">MAER240115ABC123</code>)</p>
        @if($errors->any())
            <div class="mb-4 p-3 bg-[#FCE8ED] border border-rose-200 text-[#A30D2D] rounded-xl text-xs font-medium">{{ $errors->first() }}</div>
        @endif
        <form onsubmit="event.preventDefault(); const tn = document.getElementById('tn-guest').value.trim(); if(tn) window.location.href='/track/' + encodeURIComponent(tn);" class="flex flex-col sm:flex-row gap-2.5">
            <input id="tn-guest" type="text" placeholder="Enter shipment number..." required class="flex-1 px-4 py-3 bg-[#FFF9F5] border border-[#FCE8ED] rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
            <button type="submit" class="px-6 py-3 bg-[#A30D2D] hover:bg-[#700D24] text-white font-semibold rounded-xl text-sm shadow-sm transition">Track</button>
        </form>
    </div>
</main>
</body>
</html>
