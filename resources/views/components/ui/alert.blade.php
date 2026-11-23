@props([
    'type' => 'info',
    'title' => null,
])

@php
    $styles = match ($type) {
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-800',
        'error', 'danger' => 'bg-rose-50 border-rose-200 text-rose-800',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-800',
        default => 'bg-sky-50 border-sky-200 text-sky-800',
    };
@endphp

<div role="alert" {{ $attributes->merge(['class' => "rounded-xl border px-4 py-3 text-sm {$styles}"]) }}>
    @if ($title)
        <p class="font-semibold mb-1">{{ $title }}</p>
    @endif
    <div>{{ $slot }}</div>
</div>
