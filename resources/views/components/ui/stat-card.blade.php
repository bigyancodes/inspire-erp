@props([
    'label',
    'value',
    'subtitle' => null,
    'accent' => 'indigo',
])

@php
    $accentBorder = match ($accent) {
        'emerald' => 'border-l-emerald-500',
        'amber' => 'border-l-amber-500',
        'rose' => 'border-l-rose-500',
        'sky' => 'border-l-sky-500',
        default => 'border-l-indigo-500',
    };
@endphp

<div {{ $attributes->merge(['class' => "bg-white rounded-xl border border-slate-200 border-l-4 {$accentBorder} p-5 shadow-xs"]) }}>
    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
    <p class="mt-2 text-2xl font-bold text-slate-900 tabular-nums">{{ $value }}</p>
    @if ($subtitle)
        <p class="mt-1 text-xs text-slate-500">{{ $subtitle }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-3">{{ $slot }}</div>
    @endif
</div>
