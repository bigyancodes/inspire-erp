@props([
    'label',
    'value' => null,
    'fallback' => '—',
])

<div {{ $attributes->merge(['class' => 'py-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 border-b border-slate-100 last:border-b-0']) }}>
    <dt class="text-xs font-medium text-slate-500">{{ $label }}</dt>
    <dd class="text-sm font-medium text-slate-900">
        @if ($slot->isNotEmpty())
            {{ $slot }}
        @else
            {{ filled($value) ? $value : $fallback }}
        @endif
    </dd>
</div>
