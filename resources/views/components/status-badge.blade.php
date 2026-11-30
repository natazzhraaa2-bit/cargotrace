@props(['status'])

@php
    $styles = match($status) {
        'delivered'        => 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'in_transit'       => 'bg-blue-100 text-blue-700 border-blue-200',
        'out_for_delivery' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
        'picked_up'        => 'bg-sky-100 text-sky-700 border-sky-200',
        'at_customs'       => 'bg-purple-100 text-purple-700 border-purple-200',
        'pending'          => 'bg-amber-100 text-amber-700 border-amber-200',
        'on_hold', 'failed_delivery', 'cancelled' => 'bg-[#FCE8ED] text-[#A30D2D] border-rose-200',
        'returned'         => 'bg-orange-100 text-orange-700 border-orange-200',
        default            => 'bg-slate-100 text-slate-600 border-slate-200',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase border {$styles}"]) }}>
    {{ str_replace('_', ' ', $status) }}
</span>
