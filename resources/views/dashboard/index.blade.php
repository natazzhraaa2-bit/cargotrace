@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-header')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#24212A]">Dashboard</h1>
        <p class="text-sm text-slate-500 mt-0.5">Welcome back, {{ auth()->user()->name }}! Here's your shipment overview.</p>
    </div>
    @if(auth()->user()->hasRole(['admin', 'operator']))
    <a href="{{ route('shipments.create') }}" class="px-4 py-2.5 bg-[#A30D2D] hover:bg-[#700D24] text-white text-sm font-semibold rounded-xl shadow-sm transition">+ Add Shipment</a>
    @endif
</div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-5 flex items-center space-x-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Total Shipments</p>
                <p class="text-2xl font-extrabold text-[#24212A]">{{ $stats['total'] }}</p>
                <p class="text-[11px] text-slate-400">Active &amp; historical</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-5 flex items-center space-x-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-2xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">In Transit</p>
                <p class="text-2xl font-extrabold text-[#24212A]">{{ $stats['inTransit'] }}</p>
                <p class="text-[11px] text-slate-400">Currently moving</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-5 flex items-center space-x-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Delivered</p>
                <p class="text-2xl font-extrabold text-[#24212A]">{{ $stats['delivered'] }}</p>
                <p class="text-[11px] text-emerald-600 font-semibold">Completed safely</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-5 flex items-center space-x-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500">Delayed / Exceptions</p>
                <p class="text-2xl font-extrabold text-[#24212A]">{{ $stats['delayed'] }} <span class="text-sm font-bold text-[#A30D2D]">/ {{ $stats['exceptions'] }}</span></p>
                <p class="text-[11px] text-[#A30D2D] font-semibold">
                    {{ $stats['total'] > 0 ? round(($stats['delayed'] / $stats['total']) * 100, 1) : 0 }}% delay rate
                </p>
            </div>
        </div>
    </div>

    <!-- Main Grid: Chart + Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-[#24212A]">Shipment Overview</h2>
                <span class="px-3 py-1 bg-[#FCE8ED] text-[#A30D2D] text-xs font-bold rounded-lg">Live Database</span>
            </div>
            <div class="h-64"><canvas id="overviewChart"></canvas></div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6 flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-[#24212A]">Recent Activity</h2>
                <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-[#A30D2D] hover:underline">View All &rarr;</a>
            </div>
            <div class="space-y-3 flex-1">
                @forelse($recentShipments as $shipment)
                <a href="{{ route('shipments.show', $shipment) }}" class="flex items-center justify-between p-3 rounded-xl border border-slate-100 hover:border-[#FCE8ED] hover:bg-[#FFF9F5] transition">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-[#FCE8ED] text-[#A30D2D] flex items-center justify-center flex-shrink-0 font-extrabold text-xs">
                            {{ strtoupper($shipment->transport_mode[0] ?? 'S') }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold font-mono text-[#24212A] truncate">{{ $shipment->tracking_number }}</p>
                            <p class="text-[11px] text-slate-500 truncate">
                                {{ $shipment->originLocation->code ?? '?' }} &rarr; {{ $shipment->destinationLocation->code ?? '?' }} &bull; {{ $shipment->carrier->name ?? '-' }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0 ml-2">
                        <x-status-badge :status="$shipment->status" />
                        <p class="text-[10px] text-slate-400 mt-1">{{ $shipment->created_at->diffForHumans() }}</p>
                    </div>
                </a>
                @empty
                <p class="text-sm text-slate-400 text-center py-8">No recent shipments.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Secondary Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
            <h2 class="text-base font-bold text-[#24212A] mb-4">Shipments by Status</h2>
            <div class="h-60"><canvas id="statusChart"></canvas></div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] p-6">
            <h2 class="text-base font-bold text-[#24212A] mb-4">Shipments by Carrier</h2>
            <div class="h-60"><canvas id="carrierChart"></canvas></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const byStatus = @json($stats['byStatus']);
const byCarrier = @json($stats['byCarrier']);
const monthlyTrend = @json($stats['monthlyTrend']);

const ctxOverview = document.getElementById('overviewChart').getContext('2d');
const grad = ctxOverview.createLinearGradient(0, 0, 0, 240);
grad.addColorStop(0, 'rgba(163, 13, 45, 0.28)');
grad.addColorStop(1, 'rgba(163, 13, 45, 0.0)');

const trendLabels = Object.keys(monthlyTrend).length ? Object.keys(monthlyTrend) : ['Current'];
const trendValues = Object.values(monthlyTrend).length ? Object.values(monthlyTrend) : [{{ $stats['total'] }}];

new Chart(ctxOverview, {
    type: 'line',
    data: {
        labels: trendLabels,
        datasets: [{
            label: 'Shipments',
            data: trendValues,
            borderColor: '#A30D2D',
            backgroundColor: grad,
            borderWidth: 2.5,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#A30D2D',
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: Object.keys(byStatus).map(s => s.replaceAll('_', ' ').toUpperCase()),
        datasets: [{
            data: Object.values(byStatus),
            backgroundColor: ['#A30D2D', '#10B981', '#F59E0B', '#3B82F6', '#700D24', '#8B5CF6', '#64748B']
        }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});

new Chart(document.getElementById('carrierChart'), {
    type: 'bar',
    data: {
        labels: byCarrier.map(c => c.name),
        datasets: [{
            label: 'Shipments',
            data: byCarrier.map(c => c.count),
            backgroundColor: '#A30D2D',
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
@endpush
