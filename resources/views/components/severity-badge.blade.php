@props(['severity'])

@php
    $styles = match($severity) {
        'critical', 'high' => 'bg-[#FCE8ED] text-[#A30D2D] border-rose-200',
        'medium'           => 'bg-amber-100 text-amber-700 border-amber-200',
        'low'              => 'bg-emerald-100 text-emerald-700 border-emerald-200',
        default            => 'bg-slate-100 text-slate-600 border-slate-200',
    };
    $dot = match($severity) {
        'critical', 'high' => 'bg-[#A30D2D]',
        'medium'           => 'bg-amber-500',
        'low'              => 'bg-emerald-500',
        default            => 'bg-slate-400',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase border {$styles}"]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
    {{ $severity }}
</span>
