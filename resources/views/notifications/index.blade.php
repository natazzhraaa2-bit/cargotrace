@extends('layouts.app')

@section('title', 'Notifications')

@section('page-header')
<div class="mb-5 flex items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#24212A]">Notifications</h1>
        <p class="text-sm text-slate-500 mt-0.5">Real-time shipment status and exception alerts.</p>
    </div>
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button type="submit" class="px-4 py-2 bg-[#A30D2D] hover:bg-[#700D24] text-white text-xs font-semibold rounded-xl shadow-sm transition">Mark All as Read</button>
    </form>
</div>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] divide-y divide-[#FCE8ED] overflow-hidden">
    @forelse($notifications as $notif)
    <div class="p-4 flex items-center justify-between {{ $notif->read_at ? 'bg-white' : 'bg-[#FCE8ED]/35' }}">
        <div>
            <p class="font-bold text-[#24212A] text-sm">{{ $notif->title }}</p>
            <p class="text-sm text-slate-600">{{ $notif->message }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
        </div>
        <div class="flex items-center space-x-3">
            @if($notif->shipment)
            <a href="{{ route('shipments.show', $notif->shipment_id) }}" class="text-xs font-bold text-[#A30D2D] hover:underline">View Shipment</a>
            @endif
            @if(!$notif->read_at)
            <form method="POST" action="{{ route('notifications.read', $notif) }}">
                @csrf @method('PATCH')
                <button type="submit" class="text-xs font-semibold text-slate-500 hover:text-[#24212A]">Mark Read</button>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div class="p-10 text-center text-slate-400">No notifications yet.</div>
    @endforelse
</div>
<div class="mt-4">{{ $notifications->links() }}</div>
@endsection
