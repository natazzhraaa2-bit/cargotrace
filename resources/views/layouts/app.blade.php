<!DOCTYPE html>
<html lang="en" class="h-full bg-[#FFF9F5]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — CargoTrace</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #24212A; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="h-full antialiased text-[#24212A]">
<div class="min-h-full" x-data="{ sidebarOpen: false }">

    <!-- Mobile sidebar backdrop -->
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-[#24212A]/50 backdrop-blur-xs lg:hidden" @click="sidebarOpen = false"></div>

    <!-- Cherry Red Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-[#A30D2D] via-[#880B26] to-[#700D24] text-white flex flex-col transition-transform duration-200 ease-in-out shadow-2xl">

        <!-- Brand Logo -->
        <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shadow-inner">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <span class="font-extrabold text-lg tracking-tight">CargoTrace</span>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-[#FCE8ED] hover:text-white text-xl">&times;</button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto text-sm">
            <a href="{{ route('dashboard') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>

            <a href="{{ route('shipments.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('shipments.*') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Shipments
            </a>

            <a href="{{ route('track') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('track*') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Tracking
            </a>

            @if(auth()->user()->hasRole(['admin', 'operator']))
            <a href="{{ route('exceptions.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('exceptions.*') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.07 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                Exceptions
            </a>
            @endif

            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.carriers.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.carriers.*') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                Carriers
            </a>
            <a href="{{ route('admin.locations.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.locations.*') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                Locations
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.users.*') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Users
            </a>
            <a href="{{ route('admin.audit-logs.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('admin.audit-logs.*') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Audit Logs
            </a>
            @endif

            <a href="{{ route('notifications.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('notifications.*') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                Notifications
                @php $unread = auth()->user()->unreadNotificationsCount(); @endphp
                @if($unread > 0)
                    <span class="ml-auto bg-[#FCE8ED] text-[#A30D2D] text-[10px] font-extrabold rounded-full px-2 py-0.5">{{ $unread > 9 ? '9+' : $unread }}</span>
                @endif
            </a>

            <a href="{{ route('profile.edit') }}" class="flex items-center px-3.5 py-2.5 rounded-xl font-medium transition-all {{ request()->routeIs('profile.*') ? 'bg-white/20 text-white shadow-sm' : 'text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Profile
            </a>
        </nav>

        <!-- Bottom Logout -->
        <div class="border-t border-white/10 p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium text-[#FCE8ED]/85 hover:bg-white/10 hover:text-white transition">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="lg:pl-64 flex flex-col min-h-screen">
        <!-- Top Header -->
        <header class="sticky top-0 z-20 bg-[#FFF9F5]/90 backdrop-blur border-b border-[#FCE8ED]">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8 gap-4">
                <div class="flex items-center gap-3 flex-1">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-[#24212A] hover:bg-[#FCE8ED]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <!-- Quick Search -->
                    <form action="{{ route('shipments.index') }}" method="GET" class="hidden sm:flex items-center flex-1 max-w-md relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="search" placeholder="Search anything..." class="w-full pl-10 pr-4 py-2 bg-white border border-[#FCE8ED] rounded-xl text-xs shadow-xs focus:outline-none focus:ring-2 focus:ring-[#A30D2D]/20 focus:border-[#A30D2D]">
                    </form>
                </div>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-xl text-slate-500 hover:bg-[#FCE8ED] hover:text-[#A30D2D] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if(auth()->user()->unreadNotificationsCount() > 0)
                            <span class="absolute top-1 right-1 bg-[#A30D2D] text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">{{ auth()->user()->unreadNotificationsCount() }}</span>
                        @endif
                    </a>

                    <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2.5 pl-2.5 border-l border-[#FCE8ED] hover:opacity-85 transition">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#A30D2D] to-[#700D24] text-white flex items-center justify-center text-xs font-bold shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-xs font-bold text-[#24212A] leading-none">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-400 capitalize mt-0.5">{{ auth()->user()->role }}</p>
                        </div>
                    </a>
                </div>
            </div>
        </header>

        <!-- Page Title & Flash Messages -->
        <div class="px-4 sm:px-6 lg:px-8 pt-6">
            @hasSection('page-header')
                @yield('page-header')
            @else
                <div class="mb-5">
                    <h1 class="text-2xl font-extrabold text-[#24212A]">@yield('page-title', 'CargoTrace')</h1>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center text-emerald-800 text-sm">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 p-3.5 bg-[#FCE8ED] border border-rose-200 rounded-xl text-[#A30D2D] text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <main class="flex-1 px-4 sm:px-6 lg:px-8 pb-10">
            @yield('content')
        </main>

        <footer class="text-center text-xs text-slate-400 py-4 border-t border-[#FCE8ED]">
            CargoTrace &copy; {{ date('Y') }} &bull; Global Shipment Visibility &amp; Tracking Platform &bull; Map: <a href="https://www.openstreetmap.org/copyright" class="underline hover:text-[#A30D2D]">OpenStreetMap</a>
        </footer>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
