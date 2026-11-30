@extends('layouts.app')
@section('title', 'Audit Logs')
@section('page-header')
<div class="mb-5">
    <h1 class="text-2xl font-extrabold text-[#24212A]">Audit Logs</h1>
    <p class="text-sm text-slate-500 mt-0.5">Immutable trail of system actions, actors, and timestamps.</p>
</div>
@endsection
@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-[#FCE8ED] overflow-hidden">
    <table class="min-w-full divide-y divide-[#FCE8ED] text-sm">
        <thead class="bg-[#FFF9F5]">
            <tr class="text-xs font-bold text-slate-500 uppercase">
                <th class="px-5 py-3.5 text-left">Time</th>
                <th class="px-5 py-3.5 text-left">Actor</th>
                <th class="px-5 py-3.5 text-left">Action</th>
                <th class="px-5 py-3.5 text-left">Model</th>
                <th class="px-5 py-3.5 text-left">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($logs as $log)
            <tr class="hover:bg-[#FFF9F5] transition">
                <td class="px-5 py-3.5 text-xs text-slate-500">{{ $log->created_at }}</td>
                <td class="px-5 py-3.5 font-semibold text-[#24212A]">{{ $log->user->name ?? 'System' }}</td>
                <td class="px-5 py-3.5"><span class="px-2.5 py-0.5 rounded-full text-[11px] font-mono font-bold uppercase bg-[#FCE8ED] text-[#A30D2D]">{{ $log->action }}</span></td>
                <td class="px-5 py-3.5 text-xs text-slate-600">{{ $log->model_type ? class_basename($log->model_type) . ' #' . $log->model_id : '-' }}</td>
                <td class="px-5 py-3.5 text-xs text-slate-500">{{ $log->ip_address }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-5 py-3.5 border-t border-[#FCE8ED]">{{ $logs->links() }}</div>
</div>
@endsection
