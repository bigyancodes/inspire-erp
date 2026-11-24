@props([
    'percent' => 0,
    'label' => null,
    'color' => 'indigo',
])

@php
    $clamped = max(0, min(100, (int) $percent));
    $barColor = match ($color) {
        'emerald' => 'bg-emerald-500',
        'amber' => 'bg-amber-500',
        'rose' => 'bg-rose-500',
        'sky' => 'bg-sky-500',
        default => 'bg-indigo-600',
    };
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    @if ($label)
        <div class="flex items-center justify-between text-xs font-medium text-slate-600 mb-1">
            <span>{{ $label }}</span>
            <span class="tabular-nums">{{ $clamped }}%</span>
        </div>
    @endif
    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden" role="progressbar" aria-valuenow="{{ $clamped }}" aria-valuemin="0" aria-valuemax="100">
        <div class="h-full rounded-full transition-all duration-300 {{ $barColor }}" style="width: {{ $clamped }}%"></div>
    </div>
</div>
