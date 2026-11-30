<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace — Global Shipment Visibility &amp; Tracking Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #24212A; }
    </style>
</head>
<body class="bg-[#FFF9F5] text-[#24212A] antialiased">

    <!-- Navbar -->
    <header class="sticky top-0 z-30 bg-[#FFF9F5]/95 backdrop-blur border-b border-[#FCE8ED]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#A30D2D] to-[#700D24] flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-[#24212A]">CargoTrace</span>
            </a>

            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}" class="text-[#A30D2D] font-bold border-b-2 border-[#A30D2D] pb-0.5">Home</a>
                <a href="#features" class="hover:text-[#A30D2D] transition">Features</a>
                <a href="#about" class="hover:text-[#A30D2D] transition">About</a>
                <a href="{{ route('track') }}" class="hover:text-[#A30D2D] transition">Track Shipment</a>
                <a href="#contact" class="hover:text-[#A30D2D] transition">Contact</a>
            </nav>

            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white text-sm font-semibold rounded-xl shadow-sm transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 border border-[#FCE8ED] bg-white text-[#24212A] hover:border-[#A30D2D] hover:text-[#A30D2D] text-sm font-semibold rounded-xl transition">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white text-sm font-semibold rounded-xl shadow-sm transition">Sign Up</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section with Cherry Red Logistics Artwork -->
    <section class="relative overflow-hidden min-h-[540px] flex items-center bg-[#FFF9F5]">
        <img src="{{ asset('images/hero-logistics.jpg') }}" alt="CargoTrace Global Logistics" class="absolute inset-0 w-full h-full object-cover object-right opacity-95 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-r from-[#FFF9F5] via-[#FFF9F5]/92 to-transparent pointer-events-none"></div>

        <!-- Curved Cherry Red Wave at Bottom -->
        <svg class="absolute bottom-0 left-0 w-full h-24 text-[#A30D2D] pointer-events-none" viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path fill="currentColor" fill-opacity="0.15" d="M0,40 C360,120 720,0 1080,68 C1260,102 1380,82 1440,56 L1440,120 L0,120 Z"/>
            <path fill="#FFF9F5" d="M0,88 C400,130 920,40 1440,94 L1440,120 L0,120 Z"/>
        </svg>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative z-10 w-full">
            <div class="max-w-xl space-y-5">
                <p class="text-sm font-bold text-[#A30D2D] tracking-wide">
                    Global Shipment Visibility<br>&amp; Tracking Platform
                </p>
                <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight text-[#24212A] leading-[1.1]">
                    Track. Manage. <span class="text-[#A30D2D]">Deliver.</span>
                </h1>
                <p class="text-base text-slate-600 leading-relaxed">
                    Monitor your shipments in real-time, get accurate ETA, and stay informed at every step of the journey.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('track') }}" class="px-6 py-3 bg-[#A30D2D] hover:bg-[#700D24] text-white font-semibold rounded-xl text-sm shadow-md transition inline-flex items-center">
                        Track Shipment &rarr;
                    </a>
                    <a href="#features" class="px-6 py-3 bg-white/90 border border-[#FCE8ED] hover:border-[#A30D2D] text-[#24212A] font-semibold rounded-xl text-sm transition shadow-xs">
                        Learn More
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Database Stats Strip -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
        <div class="bg-white/95 backdrop-blur rounded-2xl shadow-lg border border-[#FCE8ED] p-6 grid grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="flex items-center space-x-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-[#24212A]">{{ $shipmentsCount }}+</p>
                    <p class="text-xs text-slate-500">Shipments Tracked</p>
                </div>
            </div>
            <div class="flex items-center space-x-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-[#24212A]">{{ $countriesCount }}+</p>
                    <p class="text-xs text-slate-500">Countries Covered</p>
                </div>
            </div>
            <div class="flex items-center space-x-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-[#24212A]">{{ $carriersCount }}</p>
                    <p class="text-xs text-slate-500">Active Carriers</p>
                </div>
            </div>
            <div class="flex items-center space-x-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-[#24212A]">{{ $customersCount }}+</p>
                    <p class="text-xs text-slate-500">Happy Customers</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose CargoTrace -->
    <section id="features" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-4 space-y-4">
                <h2 class="text-3xl font-extrabold text-[#24212A]">Why Choose <br><span class="text-[#A30D2D]">CargoTrace?</span></h2>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Advanced logistics solutions for a smarter supply chain.
                </p>
                <a href="{{ route('login') }}" class="inline-flex items-center px-5 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    Explore Features &rarr;
                </a>
            </div>
            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-[#FCE8ED] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                    <div class="w-10 h-10 rounded-xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-[#24212A] text-sm">Real-Time Tracking</h3>
                    <p class="text-xs text-slate-500 mt-1">Know your shipment's location anytime.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-[#FCE8ED] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                    <div class="w-10 h-10 rounded-xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.07 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    </div>
                    <h3 class="font-bold text-[#24212A] text-sm">Delay Detection</h3>
                    <p class="text-xs text-slate-500 mt-1">Get notified about delays and exceptions.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-[#FCE8ED] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                    <div class="w-10 h-10 rounded-xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="font-bold text-[#24212A] text-sm">Smart Analytics</h3>
                    <p class="text-xs text-slate-500 mt-1">Turn data into valuable insights.</p>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-[#FCE8ED] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                    <div class="w-10 h-10 rounded-xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                    </div>
                    <h3 class="font-bold text-[#24212A] text-sm">Global Coverage</h3>
                    <p class="text-xs text-slate-500 mt-1">Track shipments worldwide.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner with Port Crane Artwork -->
    <section id="about" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div id="contact" class="relative rounded-3xl overflow-hidden border border-[#FCE8ED] shadow-lg bg-[#FCE8ED]/60 min-h-[200px] flex items-center">
            <img src="{{ asset('images/cta-port-crane.jpg') }}" alt="Port Logistics" class="absolute inset-0 w-full h-full object-cover object-right pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-r from-[#FFF9F5] via-[#FCE8ED]/90 to-transparent pointer-events-none"></div>
            <div class="relative z-10 p-8 sm:p-12 max-w-xl space-y-4">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#24212A] leading-tight">Let's build a smarter logistics future together.</h2>
                <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-[#A30D2D] hover:bg-[#700D24] text-white font-semibold rounded-xl text-sm shadow transition">
                    Get Started &rarr;
                </a>
            </div>
        </div>
    </section>

    <footer class="border-t border-[#FCE8ED] py-6 text-center text-xs text-slate-400">
        CargoTrace &copy; {{ date('Y') }} &bull; Global Shipment Visibility &amp; Tracking Platform
    </footer>
</body>
</html>
